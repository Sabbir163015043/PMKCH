<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
     public function handle(Request $request, Closure $next)
        {
            $allowedRoles = [1,2,3,4,5,6];

            if (in_array(auth()->user()->role_id, $allowedRoles)) {

                return $next($request);
            }

            return redirect()->route('home');
        }
}
