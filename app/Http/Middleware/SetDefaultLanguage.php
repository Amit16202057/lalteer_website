<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetDefaultLanguage
{

    public function handle(Request $request, Closure $next)
    {
        // Set default language to 'en' if not already set
        if (!session()->has('lang')) {
            session(['lang' => 'en']);
        }

        return $next($request);
    }
}
