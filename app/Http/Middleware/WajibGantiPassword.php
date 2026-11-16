<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WajibGantiPassword
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->wajib_ganti_password) {
            if ($request->expectsJson()) {
                return response()->json([
                    'pesan' => 'Ganti password sementara dulu.',
                    'kode' => 'WAJIB_GANTI_PASSWORD',
                ], 403);
            }

            return redirect()->route('password.ganti');
        }

        return $next($request);
    }
}