<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Verify that the authenticated user belongs to at least one of the required groups.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['status' => false, 'msg' => 'Unauthenticated'], 401);
            }

            return redirect()->route('login');
        }

        $user->loadMissing('groups');

        if (! $user->inGroup($roles)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'status' => false,
                    'msg' => 'Anda tidak memiliki hak akses untuk tindakan ini.',
                ], 403);
            }

            abort(403, 'Akses Terlarang: Anda tidak memiliki hak untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
