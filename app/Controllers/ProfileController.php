<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    // Access is protected by the 'auth' filter in app/Config/Routes.php.
    public function index()
    {
        $userModel = new UserModel();

        // Only the fields shown on the page; the password hash is never loaded.
        $user = $userModel->select('username, fullName, role')
            ->find(session()->get('id'));

        // The account no longer exists (e.g. it was deleted), so log the user out.
        if ($user === null) {
            session()->destroy();

            return redirect()->to('login');
        }

        $roleNames = [
            'student' => 'Student',
            'admin'   => 'Administrator',
        ];

        $user['roleName'] = $roleNames[$user['role']] ?? ucfirst($user['role']);

        return view('profile_view', ['user' => $user]);
    }
}
