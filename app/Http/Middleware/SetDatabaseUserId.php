<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class SetDatabaseUserId
{
    /**
     * Set the current user ID in the PostgreSQL session for Row Level Security (RLS).
     *
     * This middleware sets the 'app.current_user_id' session variable in PostgreSQL,
     * which is used by RLS policies to determine which rows a user can access.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            // Set the current user ID in PostgreSQL session for RLS policies
            DB::statement("SELECT set_config('app.current_user_id', ?, false)", [
                (string) Auth::id()
            ]);
        } else {
            // Clear the user ID for unauthenticated requests
            DB::statement("SELECT set_config('app.current_user_id', '', false)");
        }

        return $next($request);
    }
}
