<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Category Articles
    |--------------------------------------------------------------------------
    */

    public function show(string $slug)
    {
        /*
        |--------------------------------------------------------------------------
        | Future:
        |--------------------------------------------------------------------------
        | - category filtering
        | - article category page
        */

        return view('public.category.show', compact('slug'));
    }
}