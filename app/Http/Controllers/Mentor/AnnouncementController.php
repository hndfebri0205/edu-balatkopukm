<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mentor\StoreAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        if ($request->user()) {
            Announcement::markAllAsReadFor($request->user());
        }

        $editingAnnouncement = $request->integer('edit') ? Announcement::findOrFail($request->integer('edit')) : null;
        if ($editingAnnouncement) {
            abort_unless((int) $editingAnnouncement->created_by === (int) auth()->id(), 403, 'Anda hanya dapat mengedit pengumuman yang Anda buat sendiri.');
        }

        return view('mentor.pengumuman.index', [
            'announcements' => Announcement::with('creator')->latest()->get(),
            'editingAnnouncement' => $editingAnnouncement,
        ]);
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $announcement = Announcement::create([
            'created_by' => auth()->id(),
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'image_path' => $request->file('image')?->store('announcements', 'public'),
            'target' => $data['target'],
            'published_at' => now(),
        ]);

        if ($request->user()) {
            $announcement->markAsReadBy($request->user());
        }

        return back()->with('status', 'Pengumuman berhasil dipublikasikan.');
    }

    public function update(StoreAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        abort_unless((int) $announcement->created_by === (int) auth()->id(), 403, 'Anda hanya dapat memperbarui pengumuman yang Anda buat sendiri.');

        $data = $request->validated();

        $imagePath = $announcement->image_path;
        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('announcements', 'public');
        }

        $announcement->update([
            'judul' => $data['judul'],
            'isi' => $data['isi'],
            'image_path' => $imagePath,
            'target' => $data['target'],
        ]);

        return back()->with('status', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        abort_unless((int) $announcement->created_by === (int) auth()->id(), 403, 'Anda hanya dapat menghapus pengumuman yang Anda buat sendiri.');

        if ($announcement->image_path) {
            Storage::disk('public')->delete($announcement->image_path);
        }

        $announcement->delete();

        return back()->with('status', 'Pengumuman berhasil dihapus.');
    }
}
