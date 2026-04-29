<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

class LoginHistoryController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | NOTE
    |--------------------------------------------------------------------------
    | Dummy controller sementara
    |
    | Future:
    | - simpan login history
    | - device tracking
    | - ip address
    | - browser
    | - failed login
    | - activity log
    */

    public function index()
    {
        return view('user.login-history.index');
    }
}