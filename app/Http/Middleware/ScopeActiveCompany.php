<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScopeActiveCompany
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        // Check if user has an active company set
        if (!$user->active_company_id) {
            return response()->json(['error' => 'No active company set.'], 403);
        }

        // Share active company id with the request
        $request->attributes->set('active_company_id', $user->active_company_id);

        return $next($request);
    }
}
