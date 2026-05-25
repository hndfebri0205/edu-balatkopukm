<?php

namespace App\Http\Middleware;

use App\Models\Kelas;
use App\Services\MaterialAccessService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaterialAccess
{
    public function __construct(protected MaterialAccessService $accessService) {}

    /**
     * Handle an incoming request to view materials
     * Route params should include kelas_id or materi_id
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip for non-authenticated or non-peserta users
        if (! auth()->check() || auth()->user()->role !== 'peserta') {
            return $next($request);
        }

        $kelasId = $request->route('kelas_id') ?? $request->input('kelas_id');

        if (! $kelasId) {
            // Try to extract from materi
            $materiId = $request->route('materi_id') ?? $request->input('materi_id');
            if ($materiId) {
                // Would need to query materi to get kelas_id
                // For now, let through and handle in controller
                return $next($request);
            }

            return $next($request);
        }

        $kelas = Kelas::find($kelasId);

        if (! $kelas) {
            abort(404, 'Kelas tidak ditemukan');
        }

        $peserta = auth()->user();
        $canAccess = $this->accessService->canAccessMaterials($peserta, $kelas);

        if (! $canAccess) {
            $status = $this->accessService->getMaterialAccessStatus($peserta, $kelas);

            abort(403, $status['reason'] ?? 'Anda tidak dapat mengakses materi saat ini');
        }

        return $next($request);
    }
}
