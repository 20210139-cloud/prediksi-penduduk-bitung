<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Traits\HasRoles;

class AllRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     *@param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {   $check = $request->user();
        if($check->isAdmin() || $check->isUser()){
            return $next($request); // Jika sesuai, lanjutkan request
        }
        abort(404, 'PAGE NOT FOUND');
    }
}