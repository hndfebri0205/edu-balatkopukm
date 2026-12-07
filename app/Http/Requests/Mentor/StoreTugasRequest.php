<?php

namespace App\Http\Requests\Mentor;

use Illuminate\Foundation\Http\FormRequest;

class StoreTugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->canActAsMentor();
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,png,jpg,jpeg,gif,webp,txt,csv,md,json,mp4,webm,ogg,mov', 'max:51200'],
            'file_soal' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,png,jpg,jpeg,gif,webp,txt,csv,md,json,mp4,webm,ogg,mov', 'max:51200'],
            'url' => ['nullable', 'url:http,https', 'max:500'],
            'deadline' => ['required', 'date'],
            'nilai_maksimal' => ['required', 'integer', 'min:1', 'max:1000'],
            'status' => ['required', 'in:draft,aktif,selesai'],
            'url' => ['nullable', 'url'],
        ];
    }
}
