<?php

namespace App\Http\Requests\Mentor;

use App\Models\Absensi;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAbsensiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $absensi = Absensi::find($this->route('absensi'));

        if (auth()->user()?->isAdmin()) {
            return true;
        }

        return auth()->user()?->isMentor() && $absensi?->kelas->mentor_id === auth()->id();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'pertemuan' => ['sometimes', 'integer', 'min:1'],
            'deskripsi' => ['sometimes', 'nullable', 'string', 'max:500'],
            'mulai' => ['sometimes', 'date_format:Y-m-d H:i'],
            'selesai' => ['sometimes', 'date_format:Y-m-d H:i', 'after:mulai'],
            'status' => ['sometimes', Rule::in(['draft', 'aktif', 'selesai'])],
            'deadline' => ['sometimes', 'date_format:H:i'],
        ];
    }

    public function messages(): array
    {
        return [
            'pertemuan.integer' => 'Pertemuan harus berupa angka',
            'mulai.date_format' => 'Format waktu mulai tidak valid',
            'selesai.date_format' => 'Format waktu selesai tidak valid',
            'selesai.after' => 'Waktu selesai harus setelah waktu mulai',
            'status.in' => 'Status tidak valid',
            'deadline.date_format' => 'Format deadline tidak valid (format: HH:MM)',
        ];
    }
}
