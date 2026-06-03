<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'kelas_id' => ['required', 'exists:kelas,id'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'file_soal' => ['nullable', 'file', 'max:51200'],
            'deadline' => ['required', 'date'],
            'nilai_maksimal' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:draft,aktif,selesai'],
            'url' => ['nullable', 'url'],
        ];
    }
}
