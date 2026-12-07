<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnnouncementFileController extends Controller
{
    public function show(Request $request, Announcement $announcement): StreamedResponse
    {
        $this->authorizeAccess($request->user(), $announcement);

        if (! $announcement->image_path || ! Storage::disk('public')->exists($announcement->image_path)) {
            abort(404, 'File lampiran pengumuman tidak ditemukan.');
        }

        return Storage::disk('public')->response($announcement->image_path, basename($announcement->image_path));
    }

    public function download(Request $request, Announcement $announcement): StreamedResponse
    {
        $this->authorizeAccess($request->user(), $announcement);

        if (! $announcement->image_path || ! Storage::disk('public')->exists($announcement->image_path)) {
            abort(404, 'File lampiran pengumuman tidak ditemukan.');
        }

        $extension = pathinfo($announcement->image_path, PATHINFO_EXTENSION);
        $safeTitle = Str::limit(Str::slug($announcement->judul), 60, '');
        $filename = 'Pengumuman-' . ($safeTitle ?: 'Balatkop') . ($extension ? '.' . $extension : '');

        return Storage::disk('public')->download($announcement->image_path, $filename);
    }

    protected function authorizeAccess(?User $user, Announcement $announcement): void
    {
        if (! $user) {
            abort(401);
        }

        if ($user->role === 'admin') {
            return;
        }

        if ($announcement->created_by === $user->id) {
            return;
        }

        $visible = Announcement::where('id', $announcement->id)->visibleTo($user)->exists();
        abort_unless($visible, 403, 'Anda tidak memiliki hak akses untuk file pengumuman ini.');
    }
}
