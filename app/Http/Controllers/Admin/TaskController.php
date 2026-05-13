<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\Kelas;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Tugas::with('kelas')
            ->when(request('q'), fn($q) => $q->where('judul', 'like', '%'.request('q').'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalTasks = Tugas::count();
        $draftTasks = Tugas::where('status', 'draft')->count();
        $activeTasks = Tugas::where('status', 'aktif')->count();
        $completedTasks = Tugas::where('status', 'selesai')->count();

        return view('admin.tugas.index', compact('tasks', 'totalTasks', 'draftTasks', 'activeTasks', 'completedTasks'));
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $ids = (array) $request->input('ids', []);

        Tugas::whereIn('id', $ids)->delete();

        return redirect()->route('admin.tugas.index')->with('status', 'Tugas terpilih berhasil dihapus.');
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama')->get();

        return view('admin.tugas.create', compact('kelas'));
    }

    public function store(\App\Http\Requests\Admin\StoreTaskRequest $request): RedirectResponse
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'file_soal' => ['nullable', 'file', 'max:51200'],
            'deadline' => ['required', 'date'],
            'nilai_maksimal' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:draft,aktif,selesai'],
        ]);

        if ($request->hasFile('file_soal')) {
            $data['file_soal'] = $request->file('file_soal')->store('tugas_files', 'public');
        }

        Tugas::create($data);

        return redirect()->route('admin.tugas.index')->with('status', 'Tugas berhasil dibuat.');
    }

    public function edit(Tugas $task)
    {
        $kelas = Kelas::orderBy('nama')->get();

        return view('admin.tugas.edit', ['task' => $task, 'kelas' => $kelas]);
    }

    public function update(\App\Http\Requests\Admin\UpdateTaskRequest $request, Tugas $task): RedirectResponse
    {
        $data = $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'file_soal' => ['nullable', 'file', 'max:51200'],
            'deadline' => ['required', 'date'],
            'nilai_maksimal' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:draft,aktif,selesai'],
        ]);

        if ($request->hasFile('file_soal')) {
            if ($task->file_soal) {
                Storage::disk('public')->delete($task->file_soal);
            }
            $data['file_soal'] = $request->file('file_soal')->store('tugas_files', 'public');
        }

        $task->update($data);

        return redirect()->route('admin.tugas.index')->with('status', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Tugas $task): RedirectResponse
    {
        if ($task->file_soal) {
            Storage::disk('public')->delete($task->file_soal);
        }

        $task->delete();

        return redirect()->route('admin.tugas.index')->with('status', 'Tugas berhasil dihapus.');
    }
}
