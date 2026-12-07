<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('components.layouts.auth.split')] class extends Component {
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;

        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        if ($status != Password::PasswordReset) {
            $this->addError('email', __($status));

            return;
        }

        Session::flash('status', __($status));

        $this->redirectRoute('login', navigate: true);
    }
}; ?>

<div class="rounded-3xl border-2 border-slate-900 bg-white p-5 sm:p-7 md:p-8 shadow-[4px_4px_0px_0px_#0f172a] sm:shadow-[6px_6px_0px_0px_#0f172a] transition-all">
    <div class="mb-5 sm:mb-6">
        <div class="inline-flex items-center gap-2 rounded-full border-2 border-slate-900 bg-amber-300 px-3.5 py-1 text-xs font-black text-slate-950 shadow-[2px_2px_0px_0px_#0f172a] mb-2.5">
            <span class="h-2 w-2 rounded-full bg-amber-600 animate-pulse motion-reduce:animate-none"></span>
            <span>Pemulihan Akun</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-slate-950">Atur Ulang Kata Sandi</h1>
        <p class="mt-1 text-xs sm:text-sm font-medium text-slate-600 leading-relaxed">
            Silakan masukkan kata sandi baru untuk akun Anda.
        </p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-5 rounded-2xl border-2 border-slate-900 bg-emerald-100 p-3.5 text-emerald-950 shadow-[2px_2px_0px_0px_#0f172a] flex items-center gap-2.5 text-xs sm:text-sm font-bold" role="status">
            <svg class="h-5 w-5 shrink-0 text-emerald-700" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
            </svg>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form wire:submit="resetPassword" class="space-y-4">
        <!-- Email Address -->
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
            <label for="reset-password-input" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">
                Kata Sandi Baru <span class="text-rose-600">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <input
                    id="reset-password-input"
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

        <!-- Confirm Password -->
        <div>
            <label for="reset-password-confirmation" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">
                Konfirmasi Kata Sandi Baru <span class="text-rose-600">*</span>
            </label>
            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <input
                    id="reset-password-confirmation"
                    type="password"
                    name="password_confirmation"
                    wire:model="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Ulangi kata sandi baru"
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

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="min-h-[48px] w-full rounded-2xl border-2 border-slate-900 bg-[#0A34C6] hover:bg-[#0E2285] active:translate-x-0.5 active:translate-y-0.5 text-white font-black text-sm sm:text-base py-3.5 px-6 shadow-[2.5px_2.5px_0px_0px_#0f172a] sm:shadow-[3px_3px_0px_0px_#0f172a] transition-all flex items-center justify-center gap-2 cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0A34C6] disabled:opacity-75 disabled:cursor-not-allowed mt-2"
        >
            <span wire:loading.remove wire:target="resetPassword" class="inline-flex items-center gap-2">
                <span>Simpan Kata Sandi Baru</span>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </span>
            <span wire:loading wire:target="resetPassword" class="inline-flex items-center gap-2">
                <svg class="animate-spin motion-reduce:animate-none h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Menyimpan Kata Sandi...</span>
            </span>
        </button>
    </form>
</div>
