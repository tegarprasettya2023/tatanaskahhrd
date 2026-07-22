<?php

namespace App\Http\Middleware;

use App\Models\DepartmentTemplateAccess;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response as ResponseCode;

class CheckTemplateAccess
{
    /**
     * Middleware ini dipasang di group route transaction/personal.
     * Admin selalu lolos. User staff dicek berdasarkan kolom `departemen`
     * miliknya terhadap tabel department_template_access.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            return $next($request);
        }

        // Admin selalu bisa akses semua template
        if ($user->role === 'admin') {
            return $next($request);
        }

        $routeName = $request->route()?->getName();
        $templateKey = $this->resolveTemplateKey($routeName, $request);

        // Kalau route ini bukan route template spesifik (misal index/templates),
        // biarkan lewat tanpa dicek.
        if ($templateKey === null) {
            return $next($request);
        }

        // Kalau user belum punya departemen sama sekali, tolak akses ke template spesifik
        if (empty($user->departemen)) {
            abort(ResponseCode::HTTP_FORBIDDEN, 'Akun Anda belum diatur departemennya. Hubungi admin.');
        }

        $allowed = DepartmentTemplateAccess::query()
            ->forDepartemen($user->departemen)
            ->where('template_key', $templateKey)
            ->exists();

        if (!$allowed) {
            abort(ResponseCode::HTTP_FORBIDDEN, 'Anda tidak memiliki akses ke template surat ini.');
        }

        return $next($request);
    }

    private function resolveTemplateKey(?string $routeName, Request $request): ?string
    {
        if (!$routeName) {
            return null;
        }

        $prefix = 'transaction.personal.';
        if (!str_starts_with($routeName, $prefix)) {
            return null;
        }

        $rest = substr($routeName, strlen($prefix));

        if ($rest === 'index' || $rest === 'templates') {
            return null;
        }

        // Route generik: transaction.personal.create/{template} -> khusus perjanjian kerjasama
        if ($rest === 'create') {
            $template = $request->route('template');
            return $template === 'perjanjian_kerjasama' ? 'perjanjian' : null;
        }

        $segments = explode('.', $rest);
        return $segments[0] ?? null;
    }
}