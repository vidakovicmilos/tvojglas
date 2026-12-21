<?php

namespace App\Controllers;

use App\Models\PollModel;

class HomeController extends BaseController
{
    // Access is protected by the 'auth' filter in app/Config/Routes.php.
    public function index()
    {
        $pollModel = new PollModel();

        // Newest polls first; split into active and closed below.
        $polls = $pollModel->select('id, title, description, status')
            ->orderBy('createdAt', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();

        $polls = $pollModel->withResults($polls);

        // Active polls are always shown first, closed ones after them.
        $activePolls = array_filter($polls, static fn ($poll) => $poll['status'] === 'active');
        $closedPolls = array_filter($polls, static fn ($poll) => $poll['status'] === 'closed');

        return view('home_view', [
            'activePolls' => $activePolls,
            'closedPolls' => $closedPolls,
            'isAdmin'     => session()->get('role') === 'admin',
        ]);
    }
}
