<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Seller
{
   public function handle(Request $request, Closure $next)
{
    if (Auth::guard('seller')->check()) {
        return $next($request);
    }
    return redirect('/seller/login');
}

}
