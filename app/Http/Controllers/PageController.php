<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function maize(): View
    {
        return view('pages.maize');
    }

    public function feeds(): View
    {
        return view('pages.feeds');
    }

    public function partnership(): View
    {
        return view('pages.partnership');
    }

    public function media(): View
    {
        return view('pages.media');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function outlets(): View
    {
        return view('pages.outlets');
    }

    public function vacancies(): View
    {
        return view('pages.vacancies');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function terms(): View
    {
        return view('pages.terms');
    }
}
