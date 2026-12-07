<?php

namespace App\Http\Requests\Mentor;

use Illuminate\Foundation\Http\FormRequest;

class StoreEvaluationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canActAsMentor();
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['nullable', 'string', 'required_without_all:url'],
            'pertemuan' => ['required', 'integer', 'min:1'],
            'url' => ['nullable', 'url:http,https', 'max:255', 'required_without_all:isi'],
        ];
    }

    public function messages(): array
    {
        return [
            'isi.required_without_all' => 'Isi atau link evaluasi harus diisi salah satu.',
            'url.required_without_all' => 'Isi atau link evaluasi harus diisi salah satu.',
        ];
    }
}