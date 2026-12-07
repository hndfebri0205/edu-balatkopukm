<?php

namespace App\Http\Requests\Mentor;

use App\Models\Kelas;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class StoreAbsensiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $kelas = Kelas::find($this->input('kelas_id'));

        if (auth()->user()?->isAdmin()) {
            return true;
        }

        return auth()->user()?->isMentor() && $kelas?->mentor_id === auth()->id();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'kelas_id' => ['required', 'exists:kelas,id'],
            'pertemuan' => ['required', 'integer', 'min:1'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'mulai' => ['required', 'date_format:Y-m-d H:i'],
            'selesai' => ['required', 'date_format:Y-m-d H:i', 'after:mulai'],
            'status' => ['required', Rule::in(['draft', 'aktif', 'selesai'])],
            'deadline' => ['required', 'date_format:H:i'],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // HTML5 datetime-local inputs submit values like "2026-04-30T07:00".
        // Normalize them to a space-separated format accepted by our rules: "Y-m-d H:i".
        if ($this->has('mulai') && is_string($this->input('mulai'))) {
            $this->merge([
                'mulai' => str_replace('T', ' ', $this->input('mulai')),
            ]);
        }

        if ($this->has('selesai') && is_string($this->input('selesai'))) {
            $this->merge([
                'selesai' => str_replace('T', ' ', $this->input('selesai')),
            ]);
        }

        if ($this->has('deadline') && is_string($this->input('deadline')) && preg_match('/^\d{2}:\d{2}:\d{2}$/', $this->input('deadline'))) {
            $this->merge([
                'deadline' => substr($this->input('deadline'), 0, 5),
            ]);
        }
    }

    public function messages(): array
    {
        return [
            'kelas_id.required' => 'Kelas harus dipilih',
            'kelas_id.exists' => 'Kelas tidak ditemukan',
            'pertemuan.required' => 'Pertemuan harus diisi',
            'pertemuan.integer' => 'Pertemuan harus berupa angka',
            'mulai.required' => 'Waktu mulai harus diisi',
            'mulai.date_format' => 'Format waktu mulai tidak valid',
            'selesai.required' => 'Waktu selesai harus diisi',
            'selesai.date_format' => 'Format waktu selesai tidak valid',
            'selesai.after' => 'Waktu selesai harus setelah waktu mulai',
            'status.required' => 'Status harus dipilih',
            'status.in' => 'Status tidak valid',
            'deadline.required' => 'Deadline presensi harus diisi',
            'deadline.date_format' => 'Format deadline tidak valid (format: HH:MM)',
        ];
    }
}
