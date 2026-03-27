<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if (!$user instanceof User) {
            return redirect()->route('login');
        }

        // Check if user's role is in the allowed roles
        if (!in_array($user->role, $roles)) {
            // Redirect based on user's actual role
            if ($user->isSuperadmin() || $user->isGuru()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        // Check if user is active
        if (!$user->status) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Akun Anda tidak aktif. Silakan hubungi administrator.');
        }

        return $next($request);
    }
}
