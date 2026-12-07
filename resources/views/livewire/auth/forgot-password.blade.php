<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth.split')] class extends Component
{
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        Password::sendResetLink($this->only('email'));

        session()->flash('status', __('Tautan reset password akan dikirim jika akun ditemukan.'));
    }
}; ?>

<div class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-7 md:p-8 shadow-[4px_4px_0px_0px_#0f172a] sm:shadow-[6px_6px_0px_0px_#0f172a] transition-all">
    <div class="mb-5 sm:mb-6">
        <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-amber-300 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] mb-2.5">
            <span class="h-2 w-2 rounded-full bg-amber-600 animate-pulse motion-reduce:animate-none"></span>
            <span>Bantuan Akun</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-950">Lupa Kata Sandi</h1>
        <p class="mt-1 text-xs sm:text-sm font-medium text-slate-600 leading-relaxed">
            Masukkan alamat email Anda untuk menerima tautan pemulihan kata sandi.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-2xl border-2 border-slate-900 bg-emerald-100 p-3.5 text-emerald-950 shadow-[2px_2px_0px_0px_#0f172a] flex items-center gap-2.5 text-xs sm:text-sm font-bold" role="status">
            <svg class="h-5 w-5 shrink-0 text-emerald-700" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form wire:submit="sendPasswordResetLink" class="space-y-4 sm:space-y-5">
        <div>
            <label for="reset-email" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">
                Alamat Email <span class="text-rose-600">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <input
                    id="reset-email"
                    type="email"
                    name="email"
                    wire:model="email"
                    required
                    autofocus
                    placeholder="nama@email.com"
                    class="min-h-[48px] w-full rounded-2xl border-2 py-3 pl-11 pr-4 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] placeholder:text-slate-400 focus:outline-none transition-all {{ $errors->has('email') ? '!border-rose-600 !bg-rose-50/50 focus:!ring-2 focus:!ring-rose-500 focus:!border-rose-600' : 'border-slate-900 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-[#0A34C6] focus:border-slate-900' }}"
                />
            </div>
            @error('email')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-bold text-rose-600">
                    <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="min-h-[48px] w-full rounded-2xl border-2 border-slate-900 bg-[#0A34C6] hover:bg-[#0E2285] active:translate-x-0.5 active:translate-y-0.5 text-white font-black text-sm sm:text-base py-3.5 px-6 shadow-[2.5px_2.5px_0px_0px_#0f172a] sm:shadow-[3px_3px_0px_0px_#0f172a] transition-all flex items-center justify-center gap-2 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0A34C6] disabled:opacity-75 disabled:cursor-not-allowed"
        >
            <span wire:loading.remove wire:target="sendPasswordResetLink" class="inline-flex items-center gap-2">
                <span>Kirim Tautan Pemulihan</span>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </span>
            <span wire:loading wire:target="sendPasswordResetLink" class="inline-flex items-center gap-2">
                <svg class="animate-spin motion-reduce:animate-none h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Mengirim Tautan...</span>
            </span>
        </button>
    </form>

    <div class="mt-5 sm:mt-6 border-t-2 border-slate-100 pt-4 sm:pt-5 text-center">
        <p class="text-xs sm:text-sm font-semibold text-slate-600 mb-2">Ingat kata sandi Anda?</p>
        <a
            href="{{ route('login') }}"
            class="min-h-[44px] w-full rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-50 active:translate-x-0.5 active:translate-y-0.5 text-slate-900 font-black text-xs sm:text-sm py-2.5 px-4 shadow-[2px_2px_0px_0px_#0f172a] transition-all inline-flex items-center justify-center gap-2 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0A34C6]"
            wire:navigate
        >
            <span>Kembali ke Halaman Masuk</span>
        </a>
    </div>
</div>
