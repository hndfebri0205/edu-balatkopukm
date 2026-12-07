<?php

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth.split')] class extends Component
{
    #[Validate('required|string|email')]
    public string $email = '';

    #[Validate('required|string')]
    public string $password = '';

    public bool $remember = false;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->ensureIsNotRateLimited();

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }

    /**
     * Ensure the authentication request is not rate limited.
     */
    protected function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => __('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the authentication rate limiting throttle key.
     */
    protected function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->email).'|'.request()->ip());
    }
}; ?>

<div class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-7 md:p-8 shadow-[4px_4px_0px_0px_#0f172a] sm:shadow-[6px_6px_0px_0px_#0f172a] transition-all">
    
    <!-- Header Card -->
    <div class="mb-5 sm:mb-6">
        <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-amber-300 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] mb-2.5">
            <span class="h-2 w-2 rounded-full bg-amber-600 animate-pulse motion-reduce:animate-none"></span>
            <span>Portal Masuk Akun</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-950">
            Masuk ke Akun Anda
        </h1>
        <p class="mt-1 text-xs sm:text-sm font-medium text-slate-600 leading-relaxed">
            Gunakan email dan kata sandi terdaftar untuk mengakses dashboard pembelajaran.
        </p>
    </div>

    <!-- Session Status Alert -->
    @if (session('status'))
        <div class="mb-5 rounded-2xl border-2 border-slate-900 bg-emerald-100 p-3.5 text-emerald-950 shadow-[2px_2px_0px_0px_#0f172a] flex items-center gap-2.5 text-xs sm:text-sm font-bold" role="status">
            <svg class="h-5 w-5 shrink-0 text-emerald-700" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <!-- Form Section -->
    <form wire:submit="login" class="space-y-4 sm:space-y-5" x-data="{ showPassword: false }">
        
        <!-- Email Field -->
        <div>
            <label for="login-email" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">
                Alamat Email <span class="text-rose-600">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <input
                    id="login-email"
                    type="email"
                    name="email"
                    wire:model="email"
                    required
                    autofocus
                    autocomplete="email"
                    placeholder="nama@email.com"
                    class="min-h-[48px] w-full rounded-2xl border-2 py-3 pl-11 pr-4 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] placeholder:text-slate-400 placeholder:font-normal focus:outline-none transition-all {{ $errors->has('email') ? '!border-rose-600 !bg-rose-50/50 focus:!ring-2 focus:!ring-rose-500 focus:!border-rose-600' : 'border-slate-900 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-[#0A34C6] focus:border-slate-900' }}"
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

        <!-- Password Field -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="login-password" class="block text-xs font-black uppercase tracking-wider text-slate-800">
                    Kata Sandi <span class="text-rose-600">*</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-extrabold text-[#0A34C6] hover:text-[#0E2285] hover:underline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-[#0A34C6]" wire:navigate>
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <input
                    id="login-password"
                    :type="showPassword ? 'text' : 'password'"
                    type="password"
                    name="password"
                    wire:model="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi Anda"
                    class="min-h-[48px] w-full rounded-2xl border-2 py-3 pl-11 pr-12 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] placeholder:text-slate-400 placeholder:font-normal focus:outline-none transition-all {{ $errors->has('password') ? '!border-rose-600 !bg-rose-50/50 focus:!ring-2 focus:!ring-rose-500 focus:!border-rose-600' : 'border-slate-900 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-[#0A34C6] focus:border-slate-900' }}"
                />
                <!-- Show / Hide Password Button with Static & Dynamic Accessible Name -->
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    aria-label="Tampilkan kata sandi"
                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    :aria-pressed="showPassword"
                    class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-500 hover:text-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#0A34C6] rounded-r-2xl cursor-pointer"
                >
                    <!-- Eye open icon (when password hidden) -->
                    <svg x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <!-- Eye slash icon (when password shown) -->
                    <svg x-show="showPassword" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-bold text-rose-600">
                    <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Remember Me Checkbox -->
        <div class="flex items-center">
            <label for="remember-checkbox" class="inline-flex items-center gap-2.5 min-h-[44px] cursor-pointer select-none">
                <input
                    id="remember-checkbox"
                    type="checkbox"
                    wire:model="remember"
                    name="remember"
                    class="h-5 w-5 rounded-lg border-2 border-slate-900 text-[#0A34C6] shadow-[1.5px_1.5px_0px_0px_#0f172a] focus:ring-2 focus:ring-[#0A34C6] focus:ring-offset-1 transition cursor-pointer"
                />
                <span class="text-xs sm:text-sm font-bold text-slate-700">Ingat sesi saya di perangkat ini</span>
            </label>
        </div>

        <!-- Submit Button CTA -->
        <button
            type="submit"
            wire:loading.attr="disabled"
            class="min-h-[48px] w-full rounded-2xl border-2 border-slate-900 bg-[#0A34C6] hover:bg-[#0E2285] active:translate-x-0.5 active:translate-y-0.5 text-white font-black text-sm sm:text-base py-3.5 px-6 shadow-[2.5px_2.5px_0px_0px_#0f172a] sm:shadow-[3px_3px_0px_0px_#0f172a] transition-all flex items-center justify-center gap-2 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0A34C6] disabled:opacity-75 disabled:cursor-not-allowed"
        >
            <!-- Normal State -->
            <span wire:loading.remove wire:target="login" class="inline-flex items-center gap-2">
                <span>Masuk ke Dashboard</span>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </span>
            <!-- Loading State -->
            <span wire:loading wire:target="login" class="inline-flex items-center gap-2">
                <svg class="animate-spin motion-reduce:animate-none h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Memproses Masuk...</span>
            </span>
        </button>
    </form>

    <!-- Role Support Indicator (Matches Dashboard Roles) -->
    <div class="mt-5 sm:mt-6 pt-4 sm:pt-5 border-t-2 border-slate-100">
        <p class="text-[11px] font-black uppercase tracking-wider text-slate-500 text-center mb-2">
            Akses Terpadu Tiga Peran
        </p>
        <div class="flex items-center justify-center gap-2 flex-wrap">
            <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-amber-200 px-3 py-1 text-[11px] font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                <span class="h-1.5 w-1.5 rounded-full bg-amber-700"></span>
                Admin
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-indigo-200 px-3 py-1 text-[11px] font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                <span class="h-1.5 w-1.5 rounded-full bg-indigo-700"></span>
                Mentor
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full border-2 border-slate-900 bg-emerald-200 px-3 py-1 text-[11px] font-black text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a]">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-700"></span>
                Peserta
            </span>
        </div>
    </div>

    <!-- Register CTA Footer -->
    <div class="mt-5 sm:mt-6 pt-4 sm:pt-5 border-t-2 border-slate-100 text-center">
        <p class="text-xs sm:text-sm font-semibold text-slate-600 mb-2.5">
            Belum memiliki akun Akademi Balatkop UKMK?
        </p>
        <a
            href="{{ route('register') }}"
            class="min-h-[44px] w-full rounded-2xl border-2 border-slate-900 bg-[#FFCA00] hover:bg-[#F4BA00] active:translate-x-0.5 active:translate-y-0.5 text-slate-950 font-black text-xs sm:text-sm py-3 px-4 shadow-[2px_2px_0px_0px_#0f172a] transition-all inline-flex items-center justify-center gap-2 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0A34C6]"
            wire:navigate
        >
            <span>Daftar Akun Baru Sekarang</span>
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        </a>
    </div>

</div>
