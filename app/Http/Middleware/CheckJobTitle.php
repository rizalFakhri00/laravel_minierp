<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckJobTitle
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    
    public function handle($request, Closure $next, ...$jobTitles)
    {
        $jobTitles = array_map('strtolower', $jobTitles);

        if (!in_array(strtolower(auth()->user()->jobTitle->name), $jobTitles)) {
            abort(403, "Unauthorized");
        }

        return $next($request);
    }

}
