<?php

namespace App\Controllers;

class WelcomeController extends BaseController
{
    public function index(): string
    {
        return view('welcome_view');
    }
}
