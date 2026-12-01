<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Session\TokenMismatchException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $levels = [];

    protected $dontReport = [];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    public function render($request, Throwable $e)
    {
        if ($e instanceof TokenMismatchException) {
            // Detect which login page to redirect to based on URL
            if (str_contains($request->url(), '/staff/')) {
                return redirect('/staff/login')->with('error', 'Session expired. Please log in again.');
            }
            if (str_contains($request->url(), '/admin/')) {
                return redirect('/admin/login')->with('error', 'Session expired. Please log in again.');
            }
            return redirect('/')->with('error', 'Session expired. Please try again.');
        }

        return parent::render($request, $e);
    }
}
