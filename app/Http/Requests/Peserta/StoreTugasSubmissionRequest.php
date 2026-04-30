<?php

namespace App\Http\Requests\Peserta;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreTugasSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::user()?->role === 'peserta';
    }

    public function rules(): array
    {
        return [
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,rar,png,jpg,jpeg', 'max:51200', 'required_without:komentar'],
            'komentar' => ['nullable', 'string', 'max:5000', 'required_without:file'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required_without' => 'Unggah file atau isi teks/link tugas terlebih dahulu.',
            'komentar.required_without' => 'Unggah file atau isi teks/link tugas terlebih dahulu.',
            'file.file' => 'File tugas yang dikirim harus berupa file valid.',
            'file.mimes' => 'Format file tugas harus pdf, doc, docx, zip, rar, png, jpg, atau jpeg.',
            'file.max' => 'Ukuran file maksimal 50 MB.',
            'komentar.max' => 'Teks/link tugas maksimal 5000 karakter.',
        ];
    }
}
