<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ChecklistAuth
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!session()->has('user_id')) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthenticated session.'], 401);
            }
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $userRole = session('role');

        if (!empty($roles) && !in_array($userRole, $roles) && $userRole !== 'super_admin') {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
            }
            return redirect()->route('dashboard')->with('error', 'You do not have permission to access that section.');
        }

        return $next($request);
    }
}
