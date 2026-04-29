<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;

class AboutController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | About Page
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        return view('public.about.index');
    }
}