<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Unified Dashboard
    |--------------------------------------------------------------------------
    |
    | Future Logic:
    | - cek role
    | - cek permission
    | - cek actor type
    | - employee dashboard
    | - member dashboard
    | - admin dashboard
    |
    */

    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Dummy sementara
        |--------------------------------------------------------------------------
        */

        return view('user.dashboard.index');
    }
}