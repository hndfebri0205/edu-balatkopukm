<?php

use App\Http\Controllers\Admin\AbsensiController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KelasController as AdminKelasController;
use App\Http\Controllers\Admin\MaterialController as AdminMaterialController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\TaskController as AdminTaskController;
use App\Http\Controllers\Admin\TestimonialController as AdminTestimonialController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AnnouncementFileController;
use App\Http\Controllers\DiskusiController;
use App\Http\Controllers\Mentor\AbsensiController as MentorAbsensiController;
use App\Http\Controllers\Mentor\AnnouncementController as MentorAnnouncementController;
use App\Http\Controllers\Mentor\DashboardController as MentorDashboardController;
use App\Http\Controllers\Mentor\KelasController as MentorKelasController;
use App\Http\Controllers\Mentor\MonitoringController as MentorMonitoringController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Peserta\AbsensiController as PesertaAbsensiController;
use App\Http\Controllers\Peserta\AnnouncementController as PesertaAnnouncementController;
use App\Http\Controllers\Peserta\DashboardController as PesertaDashboardController;
use App\Http\Controllers\Peserta\TestimonialController as PesertaTestimonialController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', [PageController::class, 'welcome'])->name('home');

// Dashboard routes with role-based access
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('home');
        }

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'mentor' => redirect()->route('mentor.dashboard'),
            'peserta' => redirect()->route('peserta.dashboard'),
            default => redirect()->route('home'),
        };
    })->name('dashboard');

    Route::get('/admin/dashboard', AdminDashboardController::class)->name('admin.dashboard')->middleware('role:admin');
    Route::get('/mentor/dashboard', MentorDashboardController::class)->name('mentor.dashboard')->middleware('role:mentor');
    Route::get('/peserta/dashboard', PesertaDashboardController::class)->name('peserta.dashboard')->middleware('role:peserta');

    Route::get('/pengumuman/{announcement}/file', [AnnouncementFileController::class, 'show'])->name('pengumuman.file.show');
    Route::get('/pengumuman/{announcement}/download', [AnnouncementFileController::class, 'download'])->name('pengumuman.file.download');

    // Forum Diskusi Komentar (Admin, Mentor, Peserta)
    Route::post('kelas/{kelas}/diskusi/{materi}/komentar', [DiskusiController::class, 'storeKomentar'])->name('diskusi.komentar.store');
    Route::put('kelas/{kelas}/diskusi/{materi}/komentar/{komentar}', [DiskusiController::class, 'updateKomentar'])->name('diskusi.komentar.update');
    Route::delete('kelas/{kelas}/diskusi/{materi}/komentar/{komentar}', [DiskusiController::class, 'destroyKomentar'])->name('diskusi.komentar.destroy');

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('akun', [AdminUserController::class, 'index'])->name('akun.index');
        Route::post('akun', [AdminUserController::class, 'store'])->name('akun.store');
        Route::put('akun/{user}', [AdminUserController::class, 'update'])->name('akun.update');
        Route::post('akun/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('akun.reset-password');
        Route::delete('akun/{user}', [AdminUserController::class, 'destroy'])->name('akun.destroy');

        Route::get('program', [AdminProgramController::class, 'index'])->name('program.index');
        Route::post('program', [AdminProgramController::class, 'store'])->name('program.store');
        Route::put('program/{program}', [AdminProgramController::class, 'update'])->name('program.update');
        Route::delete('program/{program}', [AdminProgramController::class, 'destroy'])->name('program.destroy');

        Route::get('kelas', [AdminKelasController::class, 'index'])->name('kelas.index');
        Route::get('kelas/create', [AdminKelasController::class, 'create'])->name('kelas.create');
        Route::get('kelas/{kelas}', [AdminKelasController::class, 'show'])->name('kelas.show');
        Route::post('kelas', [AdminKelasController::class, 'store'])->name('kelas.store');
        Route::post('kelas/{kelas}/materi', [AdminKelasController::class, 'storeMateri'])->name('kelas.materi.store');
        Route::post('kelas/{kelas}/tugas', [AdminKelasController::class, 'storeTugas'])->name('kelas.tugas.store');
        Route::post('kelas/{kelas}/quiz', [AdminKelasController::class, 'storeQuiz'])->name('kelas.quiz.store');
        Route::post('kelas/{kelas}/diskusi', [AdminKelasController::class, 'storeDiskusi'])->name('kelas.diskusi.store');
        Route::post('kelas/{kelas}/evaluasi', [AdminKelasController::class, 'storeEvaluation'])->name('kelas.evaluasi.store');
        Route::get('kelas/{kelas}/tugas/{tugas}', [AdminKelasController::class, 'showTugas'])->name('kelas.tugas.show');
        Route::put('kelas/{kelas}/tugas/{tugas}/submissions/{submission}', [AdminKelasController::class, 'gradeTugasSubmission'])->name('kelas.tugas.submissions.grade');

        Route::put('kelas/{kelas}/materi/{materi}', [AdminKelasController::class, 'updateMateri'])->name('kelas.materi.update');
        Route::delete('kelas/{kelas}/materi/{materi}', [AdminKelasController::class, 'destroyMateri'])->name('kelas.materi.destroy');
        Route::put('kelas/{kelas}/quiz/{quiz}', [AdminKelasController::class, 'updateQuiz'])->name('kelas.quiz.update');
        Route::delete('kelas/{kelas}/quiz/{quiz}', [AdminKelasController::class, 'destroyQuiz'])->name('kelas.quiz.destroy');
        Route::put('kelas/{kelas}/tugas/{tugas}', [AdminKelasController::class, 'updateTugas'])->name('kelas.tugas.update');
        Route::delete('kelas/{kelas}/tugas/{tugas}', [AdminKelasController::class, 'destroyTugas'])->name('kelas.tugas.destroy');
        Route::put('kelas/{kelas}', [AdminKelasController::class, 'update'])->name('kelas.update');
        Route::delete('kelas/{kelas}', [AdminKelasController::class, 'destroy'])->name('kelas.destroy');

        Route::get('pengumuman', [AdminAnnouncementController::class, 'index'])->name('pengumuman.index');
        Route::post('pengumuman', [AdminAnnouncementController::class, 'store'])->name('pengumuman.store');
        Route::put('pengumuman/{announcement}', [AdminAnnouncementController::class, 'update'])->name('pengumuman.update');
        Route::delete('pengumuman/{announcement}', [AdminAnnouncementController::class, 'destroy'])->name('pengumuman.destroy');

        Route::get('testimoni', [AdminTestimonialController::class, 'index'])->name('testimoni.index');
        Route::put('testimoni/{testimonial}', [AdminTestimonialController::class, 'update'])->name('testimoni.update');
        Route::delete('testimoni/{testimonial}', [AdminTestimonialController::class, 'destroy'])->name('testimoni.destroy');

        Route::get('materi', [AdminMaterialController::class, 'index'])->name('materi.index');
        Route::get('materi/create', [AdminMaterialController::class, 'create'])->name('materi.create');
        Route::post('materi', [AdminMaterialController::class, 'store'])->name('materi.store');
        Route::get('materi/{material}/edit', [AdminMaterialController::class, 'edit'])->name('materi.edit');
        Route::put('materi/{material}', [AdminMaterialController::class, 'update'])->name('materi.update');
        Route::delete('materi/{material}', [AdminMaterialController::class, 'destroy'])->name('materi.destroy');
        Route::post('materi/bulk-destroy', [AdminMaterialController::class, 'bulkDestroy'])->name('materi.bulk-destroy');

        Route::get('tugas', [AdminTaskController::class, 'index'])->name('tugas.index');
        Route::get('tugas/create', [AdminTaskController::class, 'create'])->name('tugas.create');
        Route::post('tugas', [AdminTaskController::class, 'store'])->name('tugas.store');
        Route::get('tugas/{task}/edit', [AdminTaskController::class, 'edit'])->name('tugas.edit');
        Route::put('tugas/{task}', [AdminTaskController::class, 'update'])->name('tugas.update');
        Route::delete('tugas/{task}', [AdminTaskController::class, 'destroy'])->name('tugas.destroy');
        Route::post('tugas/bulk-destroy', [AdminTaskController::class, 'bulkDestroy'])->name('tugas.bulk-destroy');

        Route::get('laporan', [AdminReportController::class, 'index'])->name('laporan.index');
        Route::get('laporan/export/users', [AdminReportController::class, 'exportUsers'])->name('laporan.export-users');
        Route::get('laporan/export/classes', [AdminReportController::class, 'exportClasses'])->name('laporan.export-classes');

        // Absensi management for admin
        Route::get('absensi', [AbsensiController::class, 'index'])->name('absensi.index');
        Route::get('absensi/create', [AbsensiController::class, 'create'])->name('absensi.create');
        Route::post('absensi', [AbsensiController::class, 'store'])->name('absensi.store');
        Route::get('absensi/{absensi}', [AbsensiController::class, 'show'])->name('absensi.show');
        Route::get('absensi/{absensi}/edit', [AbsensiController::class, 'edit'])->name('absensi.edit');
        Route::put('absensi/{absensi}', [AbsensiController::class, 'update'])->name('absensi.update');
        Route::delete('absensi/{absensi}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
        Route::post('absensi/{absensi}/approve/{detail}', [AbsensiController::class, 'approveAttendance'])->name('absensi.approve');
        Route::post('absensi/{absensi}/reject/{detail}', [AbsensiController::class, 'rejectAttendance'])->name('absensi.reject');
        Route::post('absensi/{absensi}/mark-present/{detail}', [AbsensiController::class, 'markPresent'])->name('absensi.mark-present');
        Route::post('absensi/{absensi}/unlock/{detail}', [AbsensiController::class, 'unlockAttendance'])->name('absensi.unlock');
        Route::delete('absensi/{absensi}/detail/{detail}', [AbsensiController::class, 'destroyDetail'])->name('absensi.detail.destroy');
    });

    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';

Route::middleware(['auth', 'verified', 'role:mentor'])->prefix('mentor')->name('mentor.')->group(function () {
    Route::get('kelas', [MentorKelasController::class, 'index'])->name('kelas.index');
    Route::get('kelas/create', [MentorKelasController::class, 'create'])->name('kelas.create');
    Route::post('kelas', [MentorKelasController::class, 'store'])->name('kelas.store');
    Route::get('kelas/{kelas}', [MentorKelasController::class, 'show'])->name('kelas.show');
    Route::post('kelas/{kelas}/materi', [MentorKelasController::class, 'storeMateri'])->name('kelas.materi.store');
    Route::post('kelas/{kelas}/tugas', [MentorKelasController::class, 'storeTugas'])->name('kelas.tugas.store');
    Route::post('kelas/{kelas}/quiz', [MentorKelasController::class, 'storeQuiz'])->name('kelas.quiz.store');
    Route::post('kelas/{kelas}/diskusi', [MentorKelasController::class, 'storeDiskusi'])->name('kelas.diskusi.store');
    Route::post('kelas/{kelas}/evaluasi', [MentorKelasController::class, 'storeEvaluation'])->name('kelas.evaluasi.store');
    Route::get('kelas/{kelas}/tugas/{tugas}', [MentorKelasController::class, 'showTugas'])->name('kelas.tugas.show');
    Route::put('kelas/{kelas}/tugas/{tugas}/submissions/{submission}', [MentorKelasController::class, 'gradeTugasSubmission'])->name('kelas.tugas.submissions.grade');

    Route::put('kelas/{kelas}/materi/{materi}', [MentorKelasController::class, 'updateMateri'])->name('kelas.materi.update');
    Route::delete('kelas/{kelas}/materi/{materi}', [MentorKelasController::class, 'destroyMateri'])->name('kelas.materi.destroy');
    Route::put('kelas/{kelas}/quiz/{quiz}', [MentorKelasController::class, 'updateQuiz'])->name('kelas.quiz.update');
    Route::delete('kelas/{kelas}/quiz/{quiz}', [MentorKelasController::class, 'destroyQuiz'])->name('kelas.quiz.destroy');
    Route::put('kelas/{kelas}/tugas/{tugas}', [MentorKelasController::class, 'updateTugas'])->name('kelas.tugas.update');
    Route::delete('kelas/{kelas}/tugas/{tugas}', [MentorKelasController::class, 'destroyTugas'])->name('kelas.tugas.destroy');

    // Attendance routes
    Route::get('absensi', [MentorAbsensiController::class, 'index'])->name('absensi.index');
    Route::get('absensi/create', [MentorAbsensiController::class, 'create'])->name('absensi.create');
    Route::post('absensi', [MentorAbsensiController::class, 'store'])->name('absensi.store');
    Route::get('absensi/{absensi}', [MentorAbsensiController::class, 'show'])->name('absensi.show');
    Route::get('absensi/{absensi}/edit', [MentorAbsensiController::class, 'edit'])->name('absensi.edit');
    Route::put('absensi/{absensi}', [MentorAbsensiController::class, 'update'])->name('absensi.update');
    Route::delete('absensi/{absensi}', [MentorAbsensiController::class, 'destroy'])->name('absensi.destroy');
    Route::post('absensi/{absensi}/approve/{detail}', [MentorAbsensiController::class, 'approveAttendance'])->name('absensi.approve');
    Route::post('absensi/{absensi}/reject/{detail}', [MentorAbsensiController::class, 'rejectAttendance'])->name('absensi.reject');
    Route::post('absensi/{absensi}/mark-present/{detail}', [MentorAbsensiController::class, 'markPresent'])->name('absensi.mark-present');
    Route::post('absensi/{absensi}/unlock/{detail}', [MentorAbsensiController::class, 'unlockAttendance'])->name('absensi.unlock');
    Route::delete('absensi/{absensi}/detail/{detail}', [MentorAbsensiController::class, 'destroyDetail'])->name('absensi.detail.destroy');

    Route::get('pengumuman', [MentorAnnouncementController::class, 'index'])->name('pengumuman.index');
    Route::post('pengumuman', [MentorAnnouncementController::class, 'store'])->name('pengumuman.store');
    Route::put('pengumuman/{announcement}', [MentorAnnouncementController::class, 'update'])->name('pengumuman.update');
    Route::delete('pengumuman/{announcement}', [MentorAnnouncementController::class, 'destroy'])->name('pengumuman.destroy');

    // Monitoring Progress routes for Mentor
    Route::get('monitoring', [MentorMonitoringController::class, 'index'])->name('monitoring.index');
    Route::get('monitoring/{kelas}', [MentorMonitoringController::class, 'show'])->name('monitoring.show');
});

// Peserta routes
Route::middleware(['auth', 'verified', 'role:peserta'])->prefix('peserta')->name('peserta.')->group(function () {
    Route::get('dashboard', PesertaDashboardController::class)->name('dashboard');
    Route::get('kelas', [PesertaDashboardController::class, 'indexKelas'])->name('kelas.index');
    Route::post('kelas/join', [PesertaDashboardController::class, 'joinByCode'])->name('kelas.join');
    Route::get('kelas/{kelas}', [PesertaDashboardController::class, 'showKelas'])->name('kelas.show');
    Route::get('kelas/{kelas}/tugas/{tugas}', [PesertaDashboardController::class, 'showTugas'])->name('kelas.tugas.show');
    Route::post('kelas/{kelas}/tugas/{tugas}/submit', [PesertaDashboardController::class, 'submitTugas'])->name('kelas.tugas.submit');
    Route::get('kelas/{kelas}/materi/{materi}/view', [PesertaDashboardController::class, 'viewMaterial'])->name('kelas.materi.view');
    Route::get('kelas/{kelas}/materi/{materi}/download', [PesertaDashboardController::class, 'downloadMaterial'])->name('kelas.materi.download');
    Route::post('kelas/{kelas}/quiz/{quiz}/complete', [PesertaDashboardController::class, 'completeQuiz'])->name('kelas.quiz.complete');
    Route::post('kelas/{kelas}/evaluasi/submit', [PesertaDashboardController::class, 'submitEvaluation'])->name('kelas.evaluasi.submit');
    Route::get('jadwal', [PesertaDashboardController::class, 'jadwal'])->name('jadwal');
    Route::get('sertifikat', [PesertaDashboardController::class, 'sertifikat'])->name('sertifikat');
    Route::get('progress', [PesertaDashboardController::class, 'progress'])->name('progress');
    Route::get('testimonial', [PesertaTestimonialController::class, 'index'])->name('testimonial.index');
    Route::post('testimonial', [PesertaTestimonialController::class, 'store'])->name('testimonial.store');
    Route::get('pengumuman', [PesertaAnnouncementController::class, 'index'])->name('pengumuman.index');
    Route::post('kelas/presensi', [PesertaDashboardController::class, 'confirmAttendance'])->name('kelas.presensi');
    Route::get('kelas/{kelas}/evaluasi/{materi?}', [PesertaDashboardController::class, 'indexEvaluation'])->name('kelas.evaluasi.index');
    // New attendance routes
    Route::get('absensi', [PesertaAbsensiController::class, 'index'])->name('absensi.index');
    Route::get('absensi/{absensi}/submit', [PesertaAbsensiController::class, 'create'])->name('absensi.create');
    Route::post('absensi', [PesertaAbsensiController::class, 'store'])->name('absensi.store');
});
