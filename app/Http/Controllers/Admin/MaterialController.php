<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\Kelas;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Materi::with(['kelas.mentor'])
            ->when(request('q'), fn($q) => $q->where('judul', 'like', '%'.request('q').'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.materials', compact('materials'));
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama')->get();

        return view('admin.materials-create', compact('kelas'));
    }

    public function store(\App\Http\Requests\Admin\StoreMaterialRequest $request): RedirectResponse
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['nullable', 'string'],
            'pertemuan' => ['nullable', 'integer', 'min:1'],
            'tipe' => ['required', 'in:video,dokumen,link'],
            'file' => ['nullable', 'file', 'max:51200'],
            'url' => ['nullable', 'url'],
            'urutan' => ['nullable', 'integer'],
        ]);

        if ($request->hasFile('file')) {
            $data['file'] = $request->file('file')->store('materi_files', 'public');
        }

        Materi::create($data);

        return redirect()->route('admin.materials.index')->with('status', 'Materi berhasil dibuat.');
    }

    public function edit(Materi $material)
    {
        $kelas = Kelas::orderBy('nama')->get();

        return view('admin.materials-edit', ['material' => $material, 'kelas' => $kelas]);
    }

    public function update(\App\Http\Requests\Admin\UpdateMaterialRequest $request, Materi $material): RedirectResponse
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['nullable', 'string'],
            'pertemuan' => ['nullable', 'integer', 'min:1'],
            'tipe' => ['required', 'in:video,dokumen,link'],
            'file' => ['nullable', 'file', 'max:51200'],
            'url' => ['nullable', 'url'],
            'urutan' => ['nullable', 'integer'],
        ]);

        if ($request->hasFile('file')) {
            // delete old
            if ($material->file) {
                Storage::disk('public')->delete($material->file);
            }
            $data['file'] = $request->file('file')->store('materi_files', 'public');
        }

        $material->update($data);

        return redirect()->route('admin.materials.index')->with('status', 'Materi berhasil diperbarui.');
    }

    public function destroy(Materi $material): RedirectResponse
    {
        if ($material->file) {
            Storage::disk('public')->delete($material->file);
        }

        $material->delete();

        return redirect()->route('admin.materials.index')->with('status', 'Materi berhasil dihapus.');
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

        return redirect()->route('admin.materials.index')->with('status', 'Materi terpilih berhasil dihapus.');
    }
}
