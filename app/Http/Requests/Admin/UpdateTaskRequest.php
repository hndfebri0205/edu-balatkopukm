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
            'file_soal' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,png,jpg,jpeg,gif,webp,txt,csv,md,json,mp4,webm,ogg,mov', 'max:51200'],
            'url' => ['nullable', 'url:http,https', 'max:500'],
            'deadline' => ['required', 'date'],
            'nilai_maksimal' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:draft,aktif,selesai'],
            'url' => ['nullable', 'url'],
        ];
    }
}
