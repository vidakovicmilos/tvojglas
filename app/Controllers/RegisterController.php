<?php

namespace App\Controllers;

use App\Models\UserModel;

class RegisterController extends BaseController
{
    public function index()
    {
        return view('register_view');
    }

    public function store()
    {
        // Full name: trim, collapse multiple spaces, capitalize each word.
        $fullName = trim((string) $this->request->getPost('fullName'));
        $fullName = preg_replace('/\s+/u', ' ', $fullName);
        $fullName = mb_convert_case($fullName, MB_CASE_TITLE, 'UTF-8');

        $data = [
            'username'        => (string) $this->request->getPost('username'),
            'fullName'        => $fullName,
            'password'        => (string) $this->request->getPost('password'),
            'confirmPassword' => (string) $this->request->getPost('confirmPassword'),
        ];

        $rules = [
            'username' => [
                'required',
                'min_length[5]',
                'max_length[50]',
                'regex_match[/^[^\p{Lu}\s]+$/u]',
                'is_unique[users.username]',
            ],
            'fullName' => [
                'required',
                'max_length[100]',
                'regex_match[/^[\p{L} ]+$/u]',
            ],
            'password' => [
                'required',
                'min_length[8]',
                'regex_match[/^\S+$/u]',
            ],
            'confirmPassword' => [
                'required',
                'matches[password]',
            ],
        ];

        $messages = [
            'username' => [
                'required'    => 'Korisničko ime je obavezno.',
                'min_length'  => 'Korisničko ime mora imati najmanje 5 karaktera.',
                'max_length'  => 'Korisničko ime može imati najviše 50 karaktera.',
                'regex_match' => 'Korisničko ime ne smije sadržati velika slova ni razmake.',
                'is_unique'   => 'Ovo korisničko ime je već zauzeto.',
            ],
            'fullName' => [
                'required'    => 'Ime i prezime je obavezno.',
                'max_length'  => 'Ime i prezime može imati najviše 100 karaktera.',
                'regex_match' => 'Ime i prezime smije sadržati samo slova i razmake.',
            ],
            'password' => [
                'required'    => 'Lozinka je obavezna.',
                'min_length'  => 'Lozinka mora imati najmanje 8 karaktera.',
                'regex_match' => 'Lozinka ne smije sadržati razmake.',
            ],
            'confirmPassword' => [
                'required' => 'Potvrda lozinke je obavezna.',
                'matches'  => 'Lozinke se ne poklapaju.',
            ],
        ];

        // Values to refill the form with (passwords are never kept).
        $oldInput = [
            'username' => $data['username'],
            'fullName' => $data['fullName'],
        ];

        if (! $this->validateData($data, $rules, $messages)) {
            return redirect()->to('register')
                ->with('old', $oldInput)
                ->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();

        // role, isVerified, createdAt and updatedAt use the database defaults.
        $saved = $userModel->insert([
            'username'     => $data['username'],
            'fullName'     => $data['fullName'],
            'passwordHash' => password_hash($data['password'], PASSWORD_DEFAULT),
        ]);

        if (! $saved) {
            return redirect()->to('register')
                ->with('old', $oldInput)
                ->with('error', 'Registracija nije uspjela. Pokušaj ponovo.');
        }

        return redirect()->to('register')
            ->with('success', 'Nalog je uspješno kreiran.');
    }
}
