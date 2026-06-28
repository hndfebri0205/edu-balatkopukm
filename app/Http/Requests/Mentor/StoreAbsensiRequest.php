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
        $normalized = [];

        if (($mulai = $this->normalizeDateTimeInput($this->input('mulai'))) !== null) {
            $normalized['mulai'] = $mulai;
        }

        if (($selesai = $this->normalizeDateTimeInput($this->input('selesai'))) !== null) {
            $normalized['selesai'] = $selesai;
        }

        if (($deadline = $this->normalizeTimeInput($this->input('deadline'))) !== null) {
            $normalized['deadline'] = $deadline;
        }

        if ($normalized !== []) {
            $this->merge($normalized);
        }
    }

    private function normalizeDateTimeInput(mixed $value): mixed
    {
        if (! is_string($value) || $value === '') {
            return $value;
        }

        foreach (['Y-m-d\TH:i', 'Y-m-d\TH:i:s', 'Y-m-d H:i', 'Y-m-d H:i:s'] as $format) {
            try {
                return Carbon::createFromFormat($format, $value)->format('Y-m-d H:i');
            } catch (\Throwable) {
                continue;
            }
        }

        return $value;
    }

    private function normalizeTimeInput(mixed $value): mixed
    {
        if (! is_string($value) || $value === '') {
            return $value;
        }

        foreach (['H:i', 'H:i:s'] as $format) {
            try {
                return Carbon::createFromFormat($format, $value)->format('H:i');
            } catch (\Throwable) {
                continue;
            }
        }

        return $value;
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
