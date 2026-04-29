<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;

class ArticleController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Article List
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Future:
        |--------------------------------------------------------------------------
        | - pagination
        | - search
        | - category
        | - tag
        | - SEO
        */

        return view('public.article.index');
    }

    /*
    |--------------------------------------------------------------------------
    | Article Detail
    |--------------------------------------------------------------------------
    */

    public function show(string $slug)
    {
        /*
        |--------------------------------------------------------------------------
        | Future:
        |--------------------------------------------------------------------------
        | - slug article
        | - article detail
        | - related articles
        */

        return view('public.article.show', compact('slug'));
    }
}