<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED = ['ar', 'en', 'fr'];

    /**
     * Apply the language chosen by the visitor, French by default.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale($request->session()->get('locale') ?? $request->user()->locale ?? 'fr');

        return $next($request);
    }
}
