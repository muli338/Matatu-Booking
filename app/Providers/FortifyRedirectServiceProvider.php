<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class FortifyRedirectServiceProvider extends ServiceProvider
{
  public function boot()
{
    Fortify::loginView(fn () => view('auth.login'));

    $this->app->bind(
        \Laravel\Fortify\Http\Controllers\AuthenticatedSessionController::class,
        AuthenticatedSessionController::class
    );
}
}

