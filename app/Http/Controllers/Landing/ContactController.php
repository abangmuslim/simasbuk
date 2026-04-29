<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Contact Page
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        return view('public.contact.index');
    }

    /*
    |--------------------------------------------------------------------------
    | Contact Submit
    |--------------------------------------------------------------------------
    */

    public function send(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Future:
        |--------------------------------------------------------------------------
        | - validation
        | - email sending
        | - whatsapp integration
        | - contact inbox
        */

        return back()->with(
            'success',
            'Pesan berhasil dikirim'
        );
    }
}