<?php

namespace App\Http\Controllers;

use App\Models\Achievement;

class PageController extends Controller
{
    public function home()
    {
        return view('home', ['achievements' => Achievement::orderBy('id')->get()]);
    }

    public function services()
    {
        return view('services');
    }

    public function achievements()
    {
        return view('achievements', ['achievements' => Achievement::orderBy('id')->get()]);
    }

    public function team()
    {
        return view('team');
    }
}
