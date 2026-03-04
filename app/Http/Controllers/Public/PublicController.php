<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class PublicController extends Controller
{
    public function home()
    {
        return Inertia::render('Public/Home');
    }

    public function schedule()
    {
        return Inertia::render('Public/Schedule');
    }

    public function standings()
    {
        return Inertia::render('Public/Standings');
    }

    public function teams()
    {
        return Inertia::render('Public/Teams/Index');
    }

    public function teamShow()
    {
        return Inertia::render('Public/Teams/Show');
    }
}
