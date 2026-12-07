<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMaterialRequest;
use App\Http\Requests\Admin\UpdateMaterialRequest;
use App\Models\Materi;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Materi::with(['kelas.mentor', 'creator'])
            ->when(request('q'), fn($q) => $q->where('judul', 'like', '%'.request('q').'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.materi.index', compact('materials'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama')->get();

        return view('admin.materi.create', compact('kelas'));
    }

    public function store(StoreMaterialRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = Auth::id();
        $data['pertemuan'] = $data['pertemuan'] ?? 1;
        $data['urutan'] = $data['urutan'] ?? ((int) Materi::where('kelas_id', $data['kelas_id'])->max('urutan') + 1);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('materi_files', 'public');
        }

        Materi::create($data);

        return redirect()->route('admin.materi.index')->with('status', 'Materi berhasil dibuat.');
    }

    public function edit(Materi $material)
    {
        $kelas = Kelas::orderBy('nama')->get();

        return view('admin.materi.edit', ['material' => $material, 'kelas' => $kelas]);
    }

    public function update(UpdateMaterialRequest $request, Materi $material): RedirectResponse
    {
        $data = $request->validated();
        $data['pertemuan'] = $data['pertemuan'] ?? $material->pertemuan ?? 1;
        $data['urutan'] = $data['urutan'] ?? $material->urutan ?? 1;

        if ($request->hasFile('file')) {
            if ($material->file) {
                Storage::disk('public')->delete($material->file);
            }
            $data['file'] = $request->file('file')->store('materi_files', 'public');
        } else {
            unset($data['file']);
        }

        $material->update($data);

        return redirect()->route('admin.materi.index')->with('status', 'Materi berhasil diperbarui.');
    }

    public function destroy(Materi $material): RedirectResponse
    {
        if ($material->file) {
            Storage::disk('public')->delete($material->file);
        }

        $material->delete();

        return redirect()->route('admin.materi.index')->with('status', 'Materi berhasil dihapus.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = (array) $request->input('ids', []);

        $materials = Materi::whereIn('id', $ids)->get();
        foreach ($materials as $m) {
            if ($m->file) {
                Storage::disk('public')->delete($m->file);
            }
            $m->delete();
        }

        return redirect()->route('admin.materi.index')->with('status', 'Materi terpilih berhasil dihapus.');
    }
}
