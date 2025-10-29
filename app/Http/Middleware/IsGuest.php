<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsGuest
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
        // jika user sudah login, arahkan ke halaman todo
        if (Auth::check()) {
            return redirect()->route('todo.index')->with('notAllowed', 'Anda sudah login!');
        }

        // kalau belum login, boleh masuk ke halaman login/register
        return $next($request);
    }
}
