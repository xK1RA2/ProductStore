<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfCustomerAuthenticated
{
  public function handle($request, Closure $next, $guard = 'customer')
{
    if (Auth::guard($guard)->check()) {
        return redirect()->route('customer.index');
    }

    return $next($request);
}

}