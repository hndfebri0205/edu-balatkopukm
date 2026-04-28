<?php

namespace App\Http\Requests\Peserta;

use App\Models\Absensi;
use App\Models\AbsensiDetail;
use App\Models\KelasEnrollment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreAbsensiDetailRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $absensi = Absensi::find($this->input('absensi_id'));

        // Check if user is enrolled in the class
        $enrollment = KelasEnrollment::where('peserta_id', auth()->id())
            ->where('kelas_id', $absensi?->kelas_id)
            ->exists();

        return auth()->user()?->role === 'peserta' && $enrollment;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'absensi_id' => ['required', 'exists:absensis,id'],
            'image' => ['required', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'absensi_id.required' => 'Sesi presensi harus dipilih',
            'absensi_id.exists' => 'Sesi presensi tidak ditemukan',
            'image.required' => 'Foto bukti presensi harus diunggah',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpeg, png, atau jpg',
            'image.max' => 'Ukuran gambar maksimal 2MB',
        ];
    }

    /**
     * Add post validation checks for duplicate submission and deadline rules.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $absensi = Absensi::find($this->input('absensi_id'));

            if (! $absensi) {
                return;
            }

            $alreadySubmitted = AbsensiDetail::where('absensi_id', $absensi->id)
                ->where('peserta_id', auth()->id())
                ->whereNotNull('submitted_at')
                ->exists();

            if ($alreadySubmitted) {
                $validator->errors()->add('absensi_id', 'Anda sudah melakukan presensi untuk sesi ini.');
            }

            if (! $absensi->isOpen()) {
                $validator->errors()->add('absensi_id', 'Jendela presensi telah ditutup.');
            }
        });
    }
}
