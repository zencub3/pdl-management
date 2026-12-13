<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureCpjApproved
{
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        if (!Auth::check()) {
            return redirect()->route('cpj.login');
        }

        $user = $request->user();

        if (
            $user->status !== 'approved' ||
            !in_array($user->role, [
                'paralegal',
                'rehabilitation',
                'records'
            ], true)
        ) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('cpj.login')
                ->withErrors([
                    'email' => 'Your account is not authorized.'
                ]);
        }

        return $next($request);
    }
}
