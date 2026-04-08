<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    private const ROLE_MAP = [
        'admin'  => 1,
        'author' => 2,
        'user'   => 3,
    ];

    public function handle(Request $request, Closure $next, ...$roles): mixed
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Cek akun aktif
        if (isset($user->status) && (int) $user->status !== 1) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')
                ->withErrors(['email' => 'Akun Anda telah dinonaktifkan. Hubungi admin.']);
        }

        $userRole = (int) ($user->role ?? 0);

        // Admin (role 1) selalu lolos
        if ($userRole === 1) {
            return $next($request);
        }

        foreach ($roles as $role) {
            $roleInt = self::ROLE_MAP[strtolower(trim($role))] ?? null;
            if ($roleInt !== null && $userRole === $roleInt) {
                return $next($request);
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Akses ditolak.'], 403);
        }

        abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk halaman ini.');
    }
}
