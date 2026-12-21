<?php

namespace App\Controllers;

use App\Models\PollModel;
use App\Models\PollOptionModel;
use App\Models\PollVoteModel;
use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Database;
use Throwable;

class PollsController extends BaseController
{
    // Limits for the "create poll" form.
    private const MIN_OPTIONS = 2;
    private const MAX_OPTIONS = 10;

    // MySQL error code for a duplicate entry in a UNIQUE index.
    private const DUPLICATE_ENTRY = 1062;

    // Access is protected by the 'auth' filter in app/Config/Routes.php.
    public function show(int $id)
    {
        $pollModel = new PollModel();
        $poll      = $pollModel->select('id, title, description, status')->find($id);

        if ($poll === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $poll = $pollModel->withResults([$poll])[0];

        $isAdmin   = session()->get('role') === 'admin';
        $isStudent = session()->get('role') === 'student';

        // The option this student voted for, or null if they have not voted yet.
        $votedOptionId = null;

        if ($isStudent) {
            $vote = (new PollVoteModel())->select('optionId')
                ->where('pollId', $id)
                ->where('userId', session()->get('id'))
                ->first();

            $votedOptionId = $vote === null ? null : (int) $vote['optionId'];
        }

        return view('poll_detail_view', [
            'poll'          => $poll,
            'isAdmin'       => $isAdmin,
            'votedOptionId' => $votedOptionId,
            'canVote'       => $isStudent && $poll['status'] === 'active' && $votedOptionId === null,
        ]);
    }

    // Access is protected by the 'admin' filter in app/Config/Routes.php.
    public function create()
    {
        return view('poll_create_view', [
            'maxOptions' => self::MAX_OPTIONS,
        ]);
    }

    // Access is protected by the 'admin' filter in app/Config/Routes.php.
    public function store()
    {
        $data = [
            'title'       => trim((string) $this->request->getPost('title')),
            'description' => trim((string) $this->request->getPost('description')),
        ];

        // Options: trim each one and drop the empty fields.
        $options = $this->request->getPost('options');
        $options = is_array($options) ? $options : [];
        $options = array_map(static fn ($option) => trim((string) $option), $options);
        $options = array_values(array_filter($options, static fn ($option) => $option !== ''));

        $rules = [
            'title'       => 'required|min_length[3]|max_length[255]',
            'description' => 'required|max_length[2000]',
        ];

        $messages = [
            'title' => [
                'required'   => 'Naslov je obavezan.',
                'min_length' => 'Naslov mora imati najmanje 3 karaktera.',
                'max_length' => 'Naslov može imati najviše 255 karaktera.',
            ],
            'description' => [
                'required'   => 'Opis je obavezan.',
                'max_length' => 'Opis može imati najviše 2000 karaktera.',
            ],
        ];

        $errors = $this->validateData($data, $rules, $messages) ? [] : $this->validator->getErrors();

        // The options are a list, so they are checked here instead of with validation rules.
        $lowercased = array_map(static fn ($option) => mb_strtolower($option, 'UTF-8'), $options);

        if (count($options) < self::MIN_OPTIONS) {
            $errors['options'] = 'Glasanje mora imati najmanje ' . self::MIN_OPTIONS . ' opcije.';
        } elseif (count($options) > self::MAX_OPTIONS) {
            $errors['options'] = 'Glasanje može imati najviše ' . self::MAX_OPTIONS . ' opcija.';
        } elseif (max(array_map('mb_strlen', $options)) > 255) {
            $errors['options'] = 'Jedna opcija može imati najviše 255 karaktera.';
        } elseif (count(array_unique($lowercased)) !== count($options)) {
            $errors['options'] = 'Opcije ne smiju da se ponavljaju.';
        }

        $oldInput = $data + ['options' => $options];

        if ($errors !== []) {
            return redirect()->to('polls/create')
                ->with('old', $oldInput)
                ->with('errors', $errors);
        }

        $pollModel   = new PollModel();
        $optionModel = new PollOptionModel();
        $db          = Database::connect();

        // The poll and its options are saved together, or not at all.
        $db->transBegin();

        try {
            $pollId = $pollModel->insert([
                'title'       => $data['title'],
                'description' => $data['description'],
                'status'      => 'active',
            ]);

            if (! $pollId) {
                throw new DatabaseException('The poll could not be saved.');
            }

            $rows = array_map(static fn ($option) => ['pollId' => $pollId, 'optionText' => $option], $options);

            if (! $optionModel->insertBatch($rows)) {
                throw new DatabaseException('The poll options could not be saved.');
            }

            $db->transCommit();
        } catch (Throwable $e) {
            $db->transRollback();
            log_message('error', 'Creating a poll failed: ' . $e->getMessage());

            return redirect()->to('polls/create')
                ->with('old', $oldInput)
                ->with('error', 'Glasanje nije kreirano. Pokušaj ponovo.');
        }

        return redirect()->to('polls/' . $pollId)
            ->with('success', 'Glasanje je uspješno kreirano.');
    }

    // Access is protected by the 'auth' filter in app/Config/Routes.php;
    // only verified students may vote, which is checked below.
    public function vote(int $id)
    {
        $userId = (int) session()->get('id');

        if (session()->get('role') !== 'student') {
            return redirect()->to('polls/' . $id)
                ->with('error', 'Samo studenti mogu glasati.');
        }

        // Checked in the database, not only in the session, in case the account changed after login.
        $user = (new UserModel())->select('role, isVerified')->find($userId);

        if ($user === null || $user['role'] !== 'student' || (int) $user['isVerified'] !== 1) {
            return redirect()->to('polls/' . $id)
                ->with('error', 'Samo verifikovani studenti mogu glasati.');
        }

        $optionId = (int) $this->request->getPost('optionId');

        if ($optionId <= 0) {
            return redirect()->to('polls/' . $id)
                ->with('error', 'Izaberi jednu opciju prije glasanja.');
        }

        $optionModel = new PollOptionModel();
        $voteModel   = new PollVoteModel();
        $db          = Database::connect();

        $error = null;

        $db->transBegin();

        try {
            // FOR UPDATE locks the poll row until the end of the transaction,
            // so the poll cannot be closed while this vote is being saved.
            $poll = $db->query('SELECT id, status FROM polls WHERE id = ? FOR UPDATE', [$id])->getRowArray();

            if ($poll === null) {
                $db->transRollback();

                throw PageNotFoundException::forPageNotFound();
            }

            $optionBelongsToPoll = $optionModel->where('id', $optionId)
                ->where('pollId', $id)
                ->countAllResults() > 0;

            $alreadyVoted = $voteModel->where('pollId', $id)
                ->where('userId', $userId)
                ->countAllResults() > 0;

            if ($poll['status'] !== 'active') {
                $error = 'Ovo glasanje je zatvoreno i više ne prima glasove.';
            } elseif (! $optionBelongsToPoll) {
                $error = 'Izabrana opcija ne pripada ovom glasanju.';
            } elseif ($alreadyVoted) {
                $error = 'Već ste glasali u ovom glasanju.';
            } else {
                $voteModel->insert([
                    'pollId'   => $id,
                    'optionId' => $optionId,
                    'userId'   => $userId,
                ]);
            }

            if ($error === null) {
                $db->transCommit();
            } else {
                $db->transRollback();
            }
        } catch (DatabaseException $e) {
            $db->transRollback();

            // Two requests at the same moment: the UNIQUE (pollId, userId) index stops the second one.
            $error = $e->getCode() === self::DUPLICATE_ENTRY
                ? 'Već ste glasali u ovom glasanju.'
                : 'Glas nije sačuvan. Pokušaj ponovo.';

            if ($e->getCode() !== self::DUPLICATE_ENTRY) {
                log_message('error', 'Voting failed: ' . $e->getMessage());
            }
        }

        if ($error !== null) {
            return redirect()->to('polls/' . $id)->with('error', $error);
        }

        return redirect()->to('polls/' . $id)
            ->with('success', 'Hvala! Tvoj glas je uspješno zabilježen.');
    }

    // Access is protected by the 'admin' filter in app/Config/Routes.php.
    public function close(int $id)
    {
        $pollModel = new PollModel();
        $poll      = $pollModel->select('id, status')->find($id);

        if ($poll === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if ($poll['status'] === 'closed') {
            return redirect()->to('polls/' . $id)
                ->with('error', 'Ovo glasanje je već zatvoreno.');
        }

        // updatedAt has no automatic update in the database, so it is set here.
        $pollModel->builder()
            ->set('status', 'closed')
            ->set('updatedAt', 'NOW()', false)
            ->where('id', $id)
            ->where('status', 'active')
            ->update();

        return redirect()->to('polls/' . $id)
            ->with('success', 'Glasanje je zatvoreno. Novi glasovi više nisu mogući.');
    }

    // Access is protected by the 'admin' filter in app/Config/Routes.php.
    // Deletes a closed poll together with all its options and votes.
    public function delete(int $id)
    {
        // Checked here as well, so the delete never runs for a non-admin,
        // even if the route filter is changed by mistake.
        if (session()->get('role') !== 'admin') {
            return redirect()->to('home');
        }

        $db    = Database::connect();
        $error = null;

        // Votes, options and the poll are deleted together, or not at all.
        $db->transBegin();

        try {
            // FOR UPDATE locks the poll row, so its status cannot change during the delete.
            $poll = $db->query('SELECT id, status FROM polls WHERE id = ? FOR UPDATE', [$id])->getRowArray();

            if ($poll === null) {
                $db->transRollback();

                throw PageNotFoundException::forPageNotFound();
            }

            if ($poll['status'] !== 'closed') {
                $error = 'Može se obrisati samo zatvoreno glasanje.';
                $db->transRollback();
            } else {
                (new PollVoteModel())->where('pollId', $id)->delete();
                (new PollOptionModel())->where('pollId', $id)->delete();
                (new PollModel())->delete($id);

                $db->transCommit();
            }
        } catch (DatabaseException $e) {
            $db->transRollback();
            log_message('error', 'Deleting a poll failed: ' . $e->getMessage());

            $error = 'Glasanje nije obrisano. Pokušaj ponovo.';
        }

        if ($error !== null) {
            return redirect()->to('polls/' . $id)->with('error', $error);
        }

        return redirect()->to('home')
            ->with('success', 'Glasanje je obrisano, zajedno sa svim opcijama i glasovima.');
    }
}
