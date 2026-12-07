<?php

namespace App\Http\Requests\Peserta;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreQuizSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::user()?->role === 'peserta';
    }

    public function rules(): array
    {
        return [
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required' => 'Unggah bukti screenshot telah mengerjakan terlebih dahulu.',
            'file.file' => 'Bukti pengerjaan harus berupa berkas yang valid.',
            'file.mimes' => 'Format bukti harus berupa gambar (JPG, JPEG, PNG, WEBP) atau PDF.',
            'file.max' => 'Ukuran file bukti maksimal 10 MB.',
        ];
    }
}
