<?php

namespace App\Controllers;

use App\Models\UserModel;

class StudentsController extends BaseController
{
    // Access is protected by the 'admin' filter in app/Config/Routes.php.
    public function index()
    {
        // 'verified', 'unverified' or anything else (= all students).
        $status = $this->request->getGet('status');

        $userModel = new UserModel();

        // Only the fields shown on the page; the password hash is never loaded.
        $userModel->select('username, fullName, isVerified')
            ->where('role', 'student');

        if ($status === 'verified') {
            $userModel->where('isVerified', 1);
        } elseif ($status === 'unverified') {
            $userModel->where('isVerified', 0);
        } else {
            $status = 'all';
        }

        $students = $userModel->orderBy('fullName', 'ASC')->findAll();

        return view('students_view', [
            'students' => $students,
            'status'   => $status,
        ]);
    }

    // Access is protected by the 'admin' filter in app/Config/Routes.php.
    public function verify()
    {
        $username = trim((string) $this->request->getPost('username'));

        if ($username === '') {
            return redirect()->to('students')
                ->with('verifyError', 'Korisničko ime je obavezno.');
        }

        $userModel = new UserModel();
        $user      = $userModel->select('id, username, role, isVerified')
            ->where('username', $username)
            ->first();

        if ($user === null) {
            return redirect()->to('students')
                ->with('verifyUsername', $username)
                ->with('verifyError', 'Korisnik sa korisničkim imenom "' . $username . '" ne postoji.');
        }

        if ($user['role'] === 'admin') {
            return redirect()->to('students')
                ->with('verifyUsername', $username)
                ->with('verifyError', 'Korisnik "' . $user['username'] . '" je administrator, pa se ova operacija ne može izvršiti nad njim.');
        }

        if ((int) $user['isVerified'] === 1) {
            return redirect()->to('students')
                ->with('verifyUsername', $username)
                ->with('verifyError', 'Korisnik "' . $user['username'] . '" je već verifikovan.');
        }

        // isVerified is intentionally not in UserModel::$allowedFields (so registration
        // can never set it), so the protection is turned off for this one update only.
        $userModel->protect(false)->update($user['id'], ['isVerified' => 1]);

        return redirect()->to('students')
            ->with('verifySuccess', 'Korisnik "' . $user['username'] . '" je uspješno verifikovan.');
    }
}
