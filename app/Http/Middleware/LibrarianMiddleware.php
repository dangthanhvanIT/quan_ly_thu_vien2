<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LibrarianMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::get('librarian')) {
            return redirect()->route('librarian.login');
        }
        return $next($request);
    }
}
