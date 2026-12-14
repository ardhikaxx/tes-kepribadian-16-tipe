<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureParticipant
{
    /**
     * Prevent administrator accounts from starting or taking personality test sessions.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Akun administrator tidak dapat mengikuti tes kepribadian.',
                ], 403);
            }

            return redirect()->route('admin.dashboard')
                ->with('swal_warning', 'Akun administrator tidak dapat mengakses halaman tes kepribadian. Gunakan akun peserta untuk mengikuti tes.');
        }

        return $next($request);
    }
}
