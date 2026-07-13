<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class User_Auth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('s_user')) {
            return redirect('/login');
        }

        $userId = data_get($request->session()->get('s_user'), 'id');
        $user = $userId ? User::find($userId) : null;

        if (! $user) {
            $request->session()->forget('s_user');

            return redirect('/login');
        }

        $request->attributes->set('authenticated_user', $user);
        View::share('authenticatedUser', $user);

        return $next($request);
    }
}
