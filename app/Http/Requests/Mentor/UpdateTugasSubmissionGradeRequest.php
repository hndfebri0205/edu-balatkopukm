<?php

namespace App\Http\Requests\Mentor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateTugasSubmissionGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::user()?->role === 'mentor';
    }

    public function rules(): array
    {
        $tugas = $this->route('tugas');
        $maksimalNilai = $tugas?->nilai_maksimal ?? 1000;

        return [
            'nilai_mentor' => ['required', 'integer', 'min:0', 'max:'.$maksimalNilai],
            'catatan_mentor' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nilai_mentor.required' => 'Nilai tugas wajib diisi.',
            'nilai_mentor.integer' => 'Nilai tugas harus berupa angka.',
            'nilai_mentor.min' => 'Nilai tugas minimal 0.',
            'nilai_mentor.max' => 'Nilai tugas melebihi nilai maksimal tugas.',
            'catatan_mentor.max' => 'Catatan penilaian maksimal 2000 karakter.',
        ];
    }
}
