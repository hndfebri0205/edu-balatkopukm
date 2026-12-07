<?php

namespace App\Http\Controllers;

use App\Models\DiskusiKomentar;
use App\Models\Kelas;
use App\Models\KelasEnrollment;
use App\Models\Materi;
use App\Services\MaterialAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DiskusiController extends Controller
{
    /**
     * Simpan komentar/tanggapan baru (atau balasan berjenjang) pada topik diskusi.
     */
    public function storeKomentar(
        Request $request,
        Kelas $kelas,
        Materi $materi,
        MaterialAccessService $materialAccessService
    ): RedirectResponse {
        if ($redirect = $this->authorizeDiscussionAction($kelas, $materi, $materialAccessService, true)) {
            return $redirect;
        }

        $validated = $this->validateCommentInput($request);
        $parentId = $request->input('parent_id');

        if ($parentId !== null && $parentId !== '') {
            $parentExists = DiskusiKomentar::where('id', (int) $parentId)
                ->where('kelas_id', $kelas->id)
                ->where('materi_id', $materi->id)
                ->exists();

            abort_unless($parentExists, 404, 'Komentar induk tidak ditemukan pada topik ini.');
            $parentId = (int) $parentId;
        } else {
            $parentId = null;
        }

        DiskusiKomentar::create([
            'kelas_id' => $kelas->id,
            'materi_id' => $materi->id,
            'user_id' => Auth::id(),
            'parent_id' => $parentId,
            'komentar' => $validated['komentar'],
        ]);

        return back()->with('status', 'Tanggapan Anda berhasil dikirim ke forum diskusi.');
    }

    /**
     * Perbarui isi tanggapan di forum diskusi.
     */
    public function updateKomentar(
        Request $request,
        Kelas $kelas,
        Materi $materi,
        DiskusiKomentar $komentar,
        MaterialAccessService $materialAccessService
    ): RedirectResponse {
        if ($redirect = $this->authorizeDiscussionAction($kelas, $materi, $materialAccessService, false)) {
            return $redirect;
        }

        abort_unless($komentar->materi_id === $materi->id && $komentar->kelas_id === $kelas->id, 404, 'Tanggapan tidak sesuai dengan topik diskusi.');
        abort_unless($this->canModifyComment($kelas, $komentar), 403, 'Anda tidak memiliki hak untuk mengubah tanggapan ini.');

        $validated = $this->validateCommentInput($request);
        $komentar->update(['komentar' => $validated['komentar']]);

        return back()->with('status', 'Tanggapan berhasil diperbarui.');
    }

    /**
     * Hapus komentar dari topik diskusi.
     */
    public function destroyKomentar(Kelas $kelas, Materi $materi, DiskusiKomentar $komentar): RedirectResponse
    {
        abort_unless($materi->kelas_id === $kelas->id, 404, 'Materi diskusi tidak ditemukan di kelas ini.');
        abort_unless(str_starts_with(strtolower($materi->judul), 'diskusi:'), 404, 'Materi ini bukan forum diskusi.');
        abort_unless($komentar->materi_id === $materi->id && $komentar->kelas_id === $kelas->id, 404, 'Tanggapan tidak sesuai dengan topik diskusi.');
        abort_unless($this->canModifyComment($kelas, $komentar), 403, 'Anda tidak memiliki hak untuk menghapus tanggapan ini.');

        $komentar->delete();

        return back()->with('status', 'Tanggapan berhasil dihapus dari forum diskusi.');
    }

    private function authorizeDiscussionAction(
        Kelas $kelas,
        Materi $materi,
        MaterialAccessService $materialAccessService,
        bool $recordViewForPeserta
    ): ?RedirectResponse {
        abort_unless($materi->kelas_id === $kelas->id, 404, 'Materi diskusi tidak ditemukan di kelas ini.');
        abort_unless(str_starts_with(strtolower($materi->judul), 'diskusi:'), 404, 'Materi ini bukan forum diskusi.');

        $user = Auth::user();

        if ($user->role === 'mentor') {
            abort_unless($kelas->mentor_id === $user->id, 403, 'Anda bukan mentor untuk kelas ini.');
        } elseif ($user->role === 'peserta') {
            $isEnrolled = KelasEnrollment::where('peserta_id', $user->id)
                ->where('kelas_id', $kelas->id)
                ->exists();

            abort_unless($isEnrolled, 403, 'Anda tidak terdaftar di kelas ini.');

            $flowState = $materialAccessService->getFlowState($user, $kelas);
            if (! ($flowState['discussion_open'] ?? false)) {
                return redirect()->route('peserta.kelas.show', $kelas)
                    ->with('error', 'Akses diskusi saat ini masih terkunci.');
            }

            if ($recordViewForPeserta) {
                $materialAccessService->recordMaterialViewed($user, $kelas, $materi);
            }
        } elseif ($user->role !== 'admin') {
            abort(403, 'Peran Anda tidak diizinkan mengakses forum diskusi.');
        }

        return null;
    }

    private function canModifyComment(Kelas $kelas, DiskusiKomentar $komentar): bool
    {
        $user = Auth::user();

        return $user->role === 'admin'
            || ($user->role === 'mentor' && $kelas->mentor_id === $user->id)
            || $komentar->user_id === $user->id;
    }

    /**
     * @return array{komentar: string}
     */
    private function validateCommentInput(Request $request): array
    {
        return $request->validate([
            'komentar' => ['required', 'string', 'min:2', 'max:2000'],
        ], [
            'komentar.required' => 'Tanggapan atau komentar tidak boleh kosong.',
            'komentar.min' => 'Tanggapan minimal berisi 2 karakter.',
            'komentar.max' => 'Tanggapan maksimal berisi 2000 karakter.',
        ]);
    }
}
