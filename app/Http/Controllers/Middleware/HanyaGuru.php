<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Halaman pengelolaan hanya bisa dibuka oleh guru yang sudah login
class HanyaGuru
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('guru_id')) {
            return redirect('/');
        }

        return $next($request);
    }
}