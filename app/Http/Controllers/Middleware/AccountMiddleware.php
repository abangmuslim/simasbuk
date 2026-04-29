<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AccountMiddleware
{
    /*
    |--------------------------------------------------------------------------
    | Handle Request
    |--------------------------------------------------------------------------
    */

    public function handle(
        Request $request,
        Closure $next,
        ...$accounts
    ): Response {

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Belum Login
        |--------------------------------------------------------------------------
        */

        if (!$user) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu');
        }

        /*
        |--------------------------------------------------------------------------
        | Account Check
        |--------------------------------------------------------------------------
        |
        | Contoh:
        | super_admin
        | admin
        | staff
        | member
        */

        if (!in_array($user->account_type, $accounts)) {

            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}