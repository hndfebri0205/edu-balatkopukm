<?php

namespace App\Http\Requests\Mentor;

use App\Models\Absensi;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class UpdateAbsensiRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $routeAbsensi = $this->route('absensi');
        $absensi = $routeAbsensi instanceof Absensi ? $routeAbsensi : Absensi::find($routeAbsensi);

        if (auth()->user()?->isAdmin()) {
            return true;
        }

        return auth()->user()?->isMentor() && $absensi?->kelas->mentor_id === auth()->id();
    }

    protected function prepareForValidation(): void
    {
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
}
