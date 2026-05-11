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
        ];
    }

    public function messages(): array
    {
        return [
            'absensi_id.required' => 'Sesi presensi harus dipilih',
            'absensi_id.exists' => 'Sesi presensi tidak ditemukan',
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

            $pesertaId = auth()->id();

            // Check if already submitted
            $alreadySubmitted = AbsensiDetail::where('absensi_id', $absensi->id)
                ->where('peserta_id', $pesertaId)
                ->whereNotNull('submitted_at')
                ->exists();

            if ($alreadySubmitted) {
                $validator->errors()->add('absensi_id', 'Anda sudah melakukan presensi untuk sesi ini.');
                return;
            }

            // If attendance window is closed, check if this student has been unlocked by mentor
            if (! $absensi->isOpen()) {
                $isUnlocked = AbsensiDetail::where('absensi_id', $absensi->id)
                    ->where('peserta_id', $pesertaId)
                    ->where('is_unlocked', true)
                    ->exists();

                if (! $isUnlocked) {
                    $now = now();
                    $hasPassedDeadline = $absensi->deadline && $now->format('H:i:s') > $absensi->deadline;

                    $message = $hasPassedDeadline
                        ? 'Jendela presensi telah ditutup. Silakan hubungi admin atau mentor agar presensi dibuka khusus untuk Anda.'
                        : 'Jendela presensi belum dibuka atau sudah ditutup.';

                    $validator->errors()->add('absensi_id', $message);
                }
            }
        });
    }
}
