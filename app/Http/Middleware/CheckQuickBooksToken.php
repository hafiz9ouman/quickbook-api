<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;

class CheckQuickBooksToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // if user not connected yet
        if (!Session::has('token_obj')) {
            return redirect()->route('home')
                ->with('error', 'Please connect your QuickBooks account.');
        }

        $tokenObj = unserialize(Session::get('token_obj'));

        // check token expiry
        $expiration = strtotime($tokenObj->getAccessTokenExpiresAt());

        if (time() > $expiration) {
            Session::flush(); // clear expired session
            return redirect()->route('home')
                ->with('error', 'Your QuickBooks session has expired. Please reconnect.');
        }

        return $next($request);
    }
}