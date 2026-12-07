<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTaskRequest;
use App\Http\Requests\Admin\UpdateTaskRequest;
use App\Models\Tugas;
use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Tugas::with(['kelas.mentor', 'creator'])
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

        $tasks = Tugas::whereIn('id', $ids)->get();
        foreach ($tasks as $task) {
            Tugas::deleteQuestionFile($task->file_soal);
            $task->delete();
        }

        return redirect()->route('admin.tugas.index')->with('status', 'Tugas terpilih berhasil dihapus.');
    }

    public function create()
    {
        $kelas = Kelas::orderBy('nama')->get();

        return view('admin.tugas.create', compact('kelas'));
    }

    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = Auth::id();
        $data['file_soal'] = Tugas::storeQuestionFile($request->file('file_soal'));

        Tugas::create($data);

        return redirect()->route('admin.tugas.index')->with('status', 'Tugas berhasil dibuat.');
    }

    public function edit(Tugas $task)
    {
        $kelas = Kelas::orderBy('nama')->get();

        return view('admin.tugas.edit', ['task' => $task, 'kelas' => $kelas]);
    }

    public function update(UpdateTaskRequest $request, Tugas $task): RedirectResponse
    {
        $data = $request->validated();
        $data['file_soal'] = Tugas::storeQuestionFile($request->file('file_soal'), $task->file_soal);

        $task->update($data);

        return redirect()->route('admin.tugas.index')->with('status', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Tugas $task): RedirectResponse
    {
        Tugas::deleteQuestionFile($task->file_soal);
        $task->delete();

        return redirect()->route('admin.tugas.index')->with('status', 'Tugas berhasil dihapus.');
    }
}
