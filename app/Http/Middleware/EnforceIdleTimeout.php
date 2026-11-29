<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mengelola batas waktu tidak aktif (idle timeout) selama 1 jam (60 menit).
 * Jika sesi berakhir karena tidak ada interaksi, pengguna langsung logout
 * otomatis ke halaman landing page tanpa notifikasi sesi berakhir.
 */
class EnforceIdleTimeout
{
    public const AUTH_FLAG_COOKIE = 'pkloka_auth_session';

    public const LAST_ACTIVITY_KEY = 'last_activity_at';

    public function handle(Request $request, Closure $next): Response
    {
        $timeoutSeconds = max(60, (int) config('session.lifetime', 60) * 60);

        if (Auth::check()) {
            $lastActivity = $request->session()->get(self::LAST_ACTIVITY_KEY);
            $now = now()->getTimestamp();

            if (Auth::viaRemember() || ($lastActivity !== null && ($now - (int) $lastActivity) >= $timeoutSeconds)) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                $expiredCookie = Cookie::forget(self::AUTH_FLAG_COOKIE);

                if ($request->expectsJson()) {
                    return response()->json(['redirect' => route('home')], 401)->withCookie($expiredCookie);
                }

                return redirect()->route('home')->withCookie($expiredCookie);
            }

            $request->session()->put(self::LAST_ACTIVITY_KEY, $now);

            return $this->applyNoCacheHeaders($next($request));
        }

        // Jika sebelumnya pengguna sudah login (cookie penanda aktif) tetapi sesi server
        // telah kedaluwarsa saat mengakses halaman terproteksi, langsung arahkan ke landing page tanpa notifikasi.
        if ($request->cookie(self::AUTH_FLAG_COOKIE) === '1' && $this->isProtectedArea($request)) {
            $expiredCookie = Cookie::forget(self::AUTH_FLAG_COOKIE);

            if ($request->expectsJson()) {
                return response()->json(['redirect' => route('home')], 401)->withCookie($expiredCookie);
            }

            return redirect()->route('home')->withCookie($expiredCookie);
        }

        $response = $next($request);

        if ($this->isProtectedArea($request)) {
            return $this->applyNoCacheHeaders($response);
        }

        return $response;
    }

    private function applyNoCacheHeaders(Response $response): Response
    {
        // Cegah browser menyimpan halaman terproteksi di bfcache / cache HTTP
        // agar tombol Back setelah logout tidak bisa menampilkan halaman utama/dashboard.
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0, private');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');

        return $response;
    }

    private function isProtectedArea(Request $request): bool
    {
        return $request->is('admin', 'admin/*', 'company', 'company/*', 'student', 'student/*', 'dashboard', 'applications/*/resume', 'applications/*/portfolio');
    }
}
