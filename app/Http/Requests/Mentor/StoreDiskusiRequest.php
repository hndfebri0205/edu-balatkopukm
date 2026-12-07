<?php

namespace App\Http\Requests\Mentor;

use Illuminate\Foundation\Http\FormRequest;

class StoreDiskusiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->user()?->canActAsMentor();
    }

    public function rules(): array
    {
        return [
            'topik' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string'],
            'pertemuan' => ['required', 'integer', 'min:1'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,png,jpg,jpeg,gif,webp,txt,csv,md,json,mp4,webm,ogg,mov', 'max:20480'],
        ];
    }
}
