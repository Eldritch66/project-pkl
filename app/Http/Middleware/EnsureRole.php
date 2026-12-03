<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Batasi akses route berdasarkan role pengguna.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->guest(route('login'));
        }

        if (! in_array($user->role, $roles, true)) {
            $tujuan = match ($user->role) {
                'kasubag' => route('kasubag.permohonan.index'),
                'petugas' => route('petugas.permohonan.index'),
                default => route('permohonan.index'),
            };

            return redirect()
                ->to($tujuan)
                ->with('error', 'Anda tidak memiliki akses ke menu tersebut.');
        }

        return $next($request);
    }
}
