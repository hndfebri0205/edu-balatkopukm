<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMaterialRequest extends FormRequest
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
            'isi' => ['nullable', 'string'],
            'pertemuan' => ['nullable', 'integer', 'min:1'],
            'tipe' => ['required', 'in:video,dokumen,link'],
            'file' => ['nullable', 'file', 'max:51200'],
            'url' => ['nullable', 'url'],
            'urutan' => ['nullable', 'integer'],
        ];
    }
}
