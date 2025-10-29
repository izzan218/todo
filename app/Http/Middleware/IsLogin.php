<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // cek apakah user sudah login
        if (!Auth::check()) {
            return redirect()->route('login.index')->with('notAllowed', 'Silahkan login terlebih dahulu!');
        }

        // kalau belum login, arahkan ke halaman login
        return $next($request);
    }
}
