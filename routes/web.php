<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AUTH CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| DASHBOARD CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Dashboard\DashboardController;

/*
|--------------------------------------------------------------------------
| LANDING / CMS CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Landing\HomeController;
use App\Http\Controllers\Landing\ArticleController;
use App\Http\Controllers\Landing\AboutController;
use App\Http\Controllers\Landing\ContactController;

/*
|--------------------------------------------------------------------------
| ==========================================================================
| PUBLIC CMS AREA
| ==========================================================================
|--------------------------------------------------------------------------
|
| Public Website / CMS
| Tidak memerlukan login
|
| Area:
| - Landing page
| - Artikel
| - Informasi masjid
| - Kontak
| - Publikasi
|
*/

Route::controller(HomeController::class)
    ->group(function () {

        Route::get('/', 'index')
            ->name('home');
    });

/*
|--------------------------------------------------------------------------
| ARTICLES
|--------------------------------------------------------------------------
*/

Route::prefix('articles')
    ->controller(ArticleController::class)
    ->group(function () {

        Route::get('/', 'index')
            ->name('articles.index');

        Route::get('/{slug}', 'show')
            ->name('articles.show');
    });

/*
|--------------------------------------------------------------------------
| ABOUT
|--------------------------------------------------------------------------
*/

Route::controller(AboutController::class)
    ->group(function () {

        Route::get('/about', 'index')
            ->name('about');
    });

/*
|--------------------------------------------------------------------------
| CONTACT
|--------------------------------------------------------------------------
*/

Route::controller(ContactController::class)
    ->group(function () {

        Route::get('/contact', 'index')
            ->name('contact');
    });

/*
|--------------------------------------------------------------------------
| ==========================================================================
| AUTHENTICATION AREA
| ==========================================================================
|--------------------------------------------------------------------------
|
| Guest Only
|
| Area:
| - Login
| - Register
| - Forgot Password
|
*/

Route::middleware('guest')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | LOGIN
        |--------------------------------------------------------------------------
        */

        Route::controller(AuthController::class)
            ->group(function () {

                Route::get('/login', 'login')
                    ->name('login');

                Route::post('/login/process', 'loginProcess')
                    ->name('login.process');
            });

        /*
        |--------------------------------------------------------------------------
        | REGISTER
        |--------------------------------------------------------------------------
        */

        Route::controller(RegisterController::class)
            ->group(function () {

                Route::get('/register', 'register')
                    ->name('register');

                Route::post('/register/process', 'registerProcess')
                    ->name('register.process');
            });

        /*
        |--------------------------------------------------------------------------
        | FORGOT PASSWORD
        |--------------------------------------------------------------------------
        */

        Route::controller(AuthController::class)
            ->group(function () {

                Route::get('/forgot-password', 'forgotPassword')
                    ->name('forgot.password');

                Route::post('/forgot-password/process', 'forgotPasswordProcess')
                    ->name('forgot.password.process');
            });
    });

/*
|--------------------------------------------------------------------------
| ==========================================================================
| AUTHENTICATED AREA
| ==========================================================================
|--------------------------------------------------------------------------
|
| Semua area setelah login
|
*/

Route::middleware('auth')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | LOGOUT
        |--------------------------------------------------------------------------
        */

        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('logout');

        /*
        |--------------------------------------------------------------------------
        | UNIFIED DASHBOARD
        |--------------------------------------------------------------------------
        |
        | Future:
        | redirect berdasarkan actor/account
        |
        */

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| ==========================================================================
| EMPLOYEE / ERP AREA
| ==========================================================================
|--------------------------------------------------------------------------
|
| Internal Management System
|
| Actor:
| - employee
|
| Account:
| - super_admin
| - admin
| - staff
|
| Area:
| - master data
| - transaction
| - report
| - publication
| - asset
| - finance
|
*/

Route::prefix('user')
    ->name('user.')
    ->middleware([
        'auth',
        'account:super_admin,admin,staff',
        'actor:employee'
    ])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', function () {

            return view('user.dashboard.index');

        })->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | MASTER AREA
        |--------------------------------------------------------------------------
        */

        Route::prefix('master')
            ->name('master.')
            ->group(function () {

                /*
                | Future:
                | - events
                | - programs
                | - addresses
                */
            });

        /*
        |--------------------------------------------------------------------------
        | ACCOUNT AREA
        |--------------------------------------------------------------------------
        */

        Route::prefix('account')
            ->name('account.')
            ->group(function () {

                /*
                | Future:
                | - users
                | - members
                | - employees
                */
            });

        /*
        |--------------------------------------------------------------------------
        | ASSET AREA
        |--------------------------------------------------------------------------
        */

        Route::prefix('asset')
            ->name('asset.')
            ->group(function () {

                /*
                | Future:
                | - brand
                | - building
                | - room
                | - equipment
                */
            });

        /*
        |--------------------------------------------------------------------------
        | LETTER AREA
        |--------------------------------------------------------------------------
        */

        Route::prefix('letter')
            ->name('letter.')
            ->group(function () {

                /*
                | Future:
                | - type
                | - request
                | - approval
                */
            });

        /*
        |--------------------------------------------------------------------------
        | TRANSACTION AREA
        |--------------------------------------------------------------------------
        */

        Route::prefix('transaction')
            ->name('transaction.')
            ->group(function () {

                /*
                | Future:
                | - cash
                | - bazis
                | - qurban
                | - donation
                | - salary
                | - lending
                */
            });

        /*
        |--------------------------------------------------------------------------
        | REPORT AREA
        |--------------------------------------------------------------------------
        */

        Route::prefix('report')
            ->name('report.')
            ->group(function () {

                /*
                | Future:
                | - daily
                | - monthly
                | - annual
                | - cashflow
                */
            });
    });

/*
|--------------------------------------------------------------------------
| ==========================================================================
| MEMBER / SELF SERVICE AREA
| ==========================================================================
|--------------------------------------------------------------------------
|
| Personal Portal
|
| Actor:
| - member
| - employee
|
| Area:
| - personal dashboard
| - personal transaction
| - personal letters
| - self service
|
*/

Route::prefix('me')
    ->name('me.')
    ->middleware([
        'auth'
    ])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', function () {

            return view('me.dashboard.index');

        })->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | TRANSACTIONS
        |--------------------------------------------------------------------------
        */

        Route::prefix('transactions')
            ->name('transactions.')
            ->group(function () {

                /*
                | Future:
                | - index
                | - create
                | - show
                */
            });

        /*
        |--------------------------------------------------------------------------
        | LETTERS
        |--------------------------------------------------------------------------
        */

        Route::prefix('letters')
            ->name('letters.')
            ->group(function () {

                /*
                | Future:
                | - index
                | - create
                | - show
                */
            });
    });