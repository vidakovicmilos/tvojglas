<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class HomeController extends BaseController
{
    // Access is protected by the 'auth' filter in app/Config/Routes.php.
    public function index()
    {
        $polls = $this->demoPolls();

        // Active polls are always shown first, closed ones after them.
        $activePolls = array_filter($polls, static fn ($poll) => $poll['status'] === 'active');
        $closedPolls = array_filter($polls, static fn ($poll) => $poll['status'] === 'closed');

        return view('home_view', [
            'activePolls' => $activePolls,
            'closedPolls' => $closedPolls,
            'isAdmin'     => session()->get('role') === 'admin',
        ]);
    }

    // Access is protected by the 'auth' filter in app/Config/Routes.php.
    public function poll(int $id)
    {
        $polls = $this->demoPolls();

        if (! isset($polls[$id])) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('poll_detail_view', [
            'poll'    => $polls[$id],
            'isAdmin' => session()->get('role') === 'admin',
        ]);
    }

    /**
     * Demo data for the design phase. It will be replaced by a model
     * once the polls are stored in the database.
     */
    private function demoPolls(): array
    {
        $polls = [
            1 => [
                'title'       => 'Da li podržavate uvođenje novog studentskog pravilnika?',
                'description' => 'Novi studentski pravilnik donosi jasnija pravila o izostancima, rokovima za predaju radova i načinu polaganja kolokvijuma. Prije usvajanja, želimo da čujemo mišljenje svih studenata.',
                'status'      => 'active',
                'options'     => ['Za' => 45, 'Protiv' => 20],
            ],
            2 => [
                'title'       => 'Koji kabinet želite da bude renoviran?',
                'description' => 'Fakultet je obezbijedio sredstva za renoviranje jednog kabineta tokom ljetnjeg raspusta. Renoviranje uključuje novi namještaj, rasvjetu i računare. Izaberite kabinet kojem je obnova najpotrebnija.',
                'status'      => 'active',
                'options'     => ['Kabinet 101' => 38, 'Kabinet 202' => 52, 'Kabinet 303' => 17],
            ],
            3 => [
                'title'       => 'Da li podržavate produženje radnog vremena studentske čitaonice?',
                'description' => 'Predlog je da studentska čitaonica tokom ispitnih rokova radi do 22 časa, umjesto do 18 časova kao do sada.',
                'status'      => 'closed',
                'options'     => ['Da' => 112, 'Ne' => 14],
            ],
            4 => [
                'title'       => 'Koju studentsku inicijativu smatrate prioritetom?',
                'description' => 'Studentski parlament priprema plan rada za narednu godinu. Rezultati ovog glasanja pomoći će da se odredi na koju inicijativu će se usmjeriti najviše pažnje i sredstava.',
                'status'      => 'closed',
                'options'     => ['Bolji uslovi za učenje' => 64, 'Više studentskih aktivnosti' => 41, 'Modernizacija opreme' => 58],
            ],
        ];

        // Totals and percentages, so the views only display the numbers.
        foreach ($polls as $id => $poll) {
            $total   = array_sum($poll['options']);
            $maxVote = max($poll['options']);
            $options = [];

            foreach ($poll['options'] as $label => $votes) {
                $options[] = [
                    'label'     => $label,
                    'votes'     => $votes,
                    'percent'   => $total > 0 ? (int) round($votes / $total * 100) : 0,
                    'isLeading' => $total > 0 && $votes === $maxVote,
                ];
            }

            $polls[$id]['id']         = $id;
            $polls[$id]['options']    = $options;
            $polls[$id]['totalVotes'] = $total;
        }

        return $polls;
    }
}
