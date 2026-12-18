<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    // Access is protected by the 'auth' filter in app/Config/Routes.php.
    public function index()
    {
        return view('home_view');
    }
}
