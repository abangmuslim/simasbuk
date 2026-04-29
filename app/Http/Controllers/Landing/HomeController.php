<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Home Page
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Dummy Data
        |--------------------------------------------------------------------------
        |
        | Nanti:
        | - latest articles
        | - featured programs
        | - announcements
        | - prayer schedule
        | - donation summary
        |
        */

        return view('public.home.index');
    }
}