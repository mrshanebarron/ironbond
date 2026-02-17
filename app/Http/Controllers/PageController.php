<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function programs()
    {
        return view('pages.programs');
    }

    public function resources()
    {
        return view('pages.resources');
    }

    public function getInvolved()
    {
        return view('pages.get-involved');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
