<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth.split')] class extends Component {
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-7 md:p-8 shadow-[4px_4px_0px_0px_#0f172a] sm:shadow-[6px_6px_0px_0px_#0f172a] transition-all">
    <div class="mb-5 sm:mb-6">
        <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-emerald-300 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] mb-2.5">
            <span class="h-2 w-2 rounded-full bg-emerald-600 animate-pulse motion-reduce:animate-none"></span>
            <span>Pendaftaran Akun Baru</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-950">Daftar Akun Baru</h1>
        <p class="mt-1 text-xs sm:text-sm font-medium text-slate-600 leading-relaxed">
            Bergabunglah bersama ribuan pelaku UKMK Jawa Tengah untuk mengikuti pelatihan digital.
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

    <form wire:submit="register" class="space-y-4">
        <!-- Name -->
        <div>
            <label for="register-name" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">
                Nama Lengkap <span class="text-rose-600">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <input
                    id="register-name"
                    type="text"
                    name="name"
                    wire:model="name"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Nama lengkap Anda"
                    class="min-h-[48px] w-full rounded-2xl border-2 py-3 pl-11 pr-4 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] placeholder:text-slate-400 placeholder:font-normal focus:outline-none transition-all {{ $errors->has('name') ? '!border-rose-600 !bg-rose-50/50 focus:!ring-2 focus:!ring-rose-500 focus:!border-rose-600' : 'border-slate-900 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-[#0A34C6] focus:border-slate-900' }}"
                />
            </div>
            @error('name')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-bold text-rose-600">
                    <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Email -->
        <div>
            <label for="register-email" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">
                Alamat Email <span class="text-rose-600">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <input
                    id="register-email"
                    type="email"
                    name="email"
                    wire:model="email"
                    required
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

        <!-- Password -->
        <div>
            <label for="register-password" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">
                Kata Sandi <span class="text-rose-600">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <input
                    id="register-password"
                    type="password"
                    name="password"
                    wire:model="password"
                    required
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="min-h-[48px] w-full rounded-2xl border-2 py-3 pl-11 pr-4 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] placeholder:text-slate-400 placeholder:font-normal focus:outline-none transition-all {{ $errors->has('password') ? '!border-rose-600 !bg-rose-50/50 focus:!ring-2 focus:!ring-rose-500 focus:!border-rose-600' : 'border-slate-900 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-[#0A34C6] focus:border-slate-900' }}"
                />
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

        <!-- Password Confirmation -->
        <div>
            <label for="register-password-confirmation" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">
                Konfirmasi Kata Sandi <span class="text-rose-600">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <input
                    id="register-password-confirmation"
                    type="password"
                    name="password_confirmation"
                    wire:model="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi kata sandi Anda"
                    class="min-h-[48px] w-full rounded-2xl border-2 py-3 pl-11 pr-4 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] placeholder:text-slate-400 placeholder:font-normal focus:outline-none transition-all {{ $errors->has('password_confirmation') ? '!border-rose-600 !bg-rose-50/50 focus:!ring-2 focus:!ring-rose-500 focus:!border-rose-600' : 'border-slate-900 bg-slate-50 focus:bg-white focus:ring-2 focus:ring-[#0A34C6] focus:border-slate-900' }}"
                />
            </div>
            @error('password_confirmation')
                <p class="mt-1.5 flex items-center gap-1.5 text-xs font-bold text-rose-600">
                    <svg class="h-4 w-4 shrink-0" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <!-- Submit Button CTA -->
        <button
            type="submit"
            wire:loading.attr="disabled"
            class="min-h-[48px] w-full rounded-2xl border-2 border-slate-900 bg-[#0A34C6] hover:bg-[#0E2285] active:translate-x-0.5 active:translate-y-0.5 text-white font-black text-sm sm:text-base py-3.5 px-6 shadow-[2.5px_2.5px_0px_0px_#0f172a] sm:shadow-[3px_3px_0px_0px_#0f172a] transition-all flex items-center justify-center gap-2 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0A34C6] disabled:opacity-75 disabled:cursor-not-allowed mt-2"
        >
            <span wire:loading.remove wire:target="register" class="inline-flex items-center gap-2">
                <span>Daftar Sekarang</span>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </span>
            <span wire:loading wire:target="register" class="inline-flex items-center gap-2">
                <svg class="animate-spin motion-reduce:animate-none h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Mendaftarkan Akun...</span>
            </span>
        </button>
    </form>

    <div class="mt-5 sm:mt-6 border-t-2 border-slate-100 pt-4 sm:pt-5 text-center">
        <p class="text-xs sm:text-sm font-semibold text-slate-600 mb-2">Sudah memiliki akun?</p>
        <a
            href="{{ route('login') }}"
            class="min-h-[44px] w-full rounded-2xl border-2 border-slate-900 bg-white hover:bg-slate-50 active:translate-x-0.5 active:translate-y-0.5 text-slate-900 font-black text-xs sm:text-sm py-2.5 px-4 shadow-[2px_2px_0px_0px_#0f172a] transition-all inline-flex items-center justify-center gap-2 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0A34C6]"
            wire:navigate
        >
            <span>Masuk ke Akun Terdaftar</span>
        </a>
    </div>
</div>
