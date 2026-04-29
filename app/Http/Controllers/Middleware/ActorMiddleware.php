<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ActorMiddleware
{
    /*
    |--------------------------------------------------------------------------
    | Handle Request
    |--------------------------------------------------------------------------
    */

    public function handle(
        Request $request,
        Closure $next,
        ...$actors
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
        | Actor Check
        |--------------------------------------------------------------------------
        */

        $userActor = $user->actor_type;

        /*
        |--------------------------------------------------------------------------
        | Contoh:
        | employee
        | member
        */

        if (!in_array($userActor, $actors)) {

            abort(403, 'Actor tidak memiliki akses');
        }

        return $next($request);
    }
}