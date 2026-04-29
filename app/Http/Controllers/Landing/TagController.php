<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;

class TagController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Tag Articles
    |--------------------------------------------------------------------------
    */

    public function show(string $slug)
    {
        /*
        |--------------------------------------------------------------------------
        | Future:
        |--------------------------------------------------------------------------
        | - tag filtering
        | - related tags
        */

        return view('public.tag.show', compact('slug'));
    }
}