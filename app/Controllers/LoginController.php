<?php

namespace App\Controllers;

use App\Models\UserModel;

class LoginController extends BaseController
{
    public function index()
    {
        return view('login_view');
    }

    public function authenticate()
    {
        $data = [
            'username' => trim((string) $this->request->getPost('username')),
            'password' => (string) $this->request->getPost('password'),
        ];

        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        $messages = [
            'username' => ['required' => 'Korisničko ime je obavezno.'],
            'password' => ['required' => 'Lozinka je obavezna.'],
        ];

        // Values to refill the form with (the password is never kept).
        $oldInput = ['username' => $data['username']];

        if (! $this->validateData($data, $rules, $messages)) {
            return redirect()->to('login')
                ->with('old', $oldInput)
                ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $user      = $userModel->where('username', $data['username'])->first();

        // Same message for an unknown username and a wrong password,
        // so nobody can find out which usernames exist.
        if ($user === null || ! password_verify($data['password'], $user['passwordHash'])) {
            return redirect()->to('login')
                ->with('old', $oldInput)
                ->with('error', 'Pogrešno korisničko ime ili lozinka.');
        }

        // Only an account verified by the administrator may log in.
        if ((int) $user['isVerified'] !== 1) {
            return redirect()->to('login')
                ->with('old', $oldInput)
                ->with('error', 'Vaš nalog još uvijek nije verifikovan od strane administratora.');
        }

        // New session ID after login protects against session fixation.
        session()->regenerate(true);

        session()->set([
            'id'         => $user['id'],
            'username'   => $user['username'],
            'fullName'   => $user['fullName'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to('/');
    }

    public function logout()
    {
        // Removes all session data, so the user is no longer logged in.
        session()->destroy();

        return redirect()->to('/');
    }
}
