<x-layouts.app>
<div class="h-full bg-[#F0F5FF] py-6 sm:py-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-6">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <span class="inline-block rounded-full border-2 border-slate-900 bg-amber-300 px-3 py-0.5 text-xs font-black uppercase text-slate-900 shadow-[1.5px_1.5px_0px_0px_#0f172a] mb-2">
                    Kelola Pengguna
                </span>
                <h1 class="text-3xl font-black text-slate-900">Manajemen Akun</h1>
                <p class="text-xs sm:text-sm font-medium text-slate-600 mt-1">Tambah mentor, peserta, edit data profil, dan atur hak akses akun sistem.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center rounded-2xl border-2 border-slate-900 bg-white px-5 py-2.5 text-xs sm:text-sm font-black text-slate-800 shadow-[2px_2px_0px_0px_#0f172a] hover:bg-sky-50 transition">
                Kembali ke Dashboard
            </a>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border-2 border-slate-900 bg-emerald-200 px-5 py-3.5 text-sm font-bold text-slate-950 shadow-[3px_3px_0px_0px_#0f172a]">
                {{ session('status') }}
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-[1.2fr_1fr]">
            <!-- Form Card -->
            <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="mb-5 flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-black text-slate-900">{{ $editingUser ? 'Edit Akun' : 'Tambah Akun Baru' }}</h2>
                        <p class="text-xs font-medium text-slate-500">Lengkapi formulir di bawah ini dengan benar.</p>
                    </div>
                    @if ($editingUser)
                        <a href="{{ route('admin.akun.index') }}" class="text-xs font-black text-blue-600 hover:underline">Batal edit</a>
                    @endif
                </div>

                <form method="POST" action="{{ $editingUser ? route('admin.akun.update', $editingUser) : route('admin.akun.store') }}" enctype="multipart/form-data" class="grid gap-4 md:grid-cols-2">
                    @csrf
                    @if ($editingUser)
                        @method('PUT')
                    @endif

                    <label class="block">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-700">Nama Lengkap</span>
                        <input name="name" value="{{ old('name', $editingUser?->name) }}" class="mt-1.5 w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-bold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                    </label>

                    <label class="block">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-700">Email</span>
                        <input type="email" name="email" value="{{ old('email', $editingUser?->email) }}" class="mt-1.5 w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-bold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                    </label>

                    <label class="block">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-700">Username</span>
                        <input name="username" value="{{ old('username', $editingUser?->username) }}" class="mt-1.5 w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-bold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                    </label>

                    <label class="block">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-700">Peran Akun</span>
                        <select name="role" class="mt-1.5 w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-bold text-slate-900 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" required>
                            @foreach (['admin' => 'Admin', 'mentor' => 'Mentor', 'peserta' => 'Peserta'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('role', $editingUser?->role) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="block md:col-span-2" x-data="{ showPassword: false }">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-700">Password {{ $editingUser ? '(kosongkan jika tidak diubah)' : '' }}</span>
                        <div class="relative mt-1.5">
                            <input x-bind:type="showPassword ? 'text' : 'password'" name="password" class="w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 pr-20 text-sm font-bold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden" {{ $editingUser ? '' : 'required' }}>
                            <button
                                type="button"
                                x-on:click="showPassword = !showPassword"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 rounded-xl border border-slate-900 bg-white px-2 py-1 text-xs font-bold text-slate-700 hover:bg-slate-100"
                            >
                                <span x-text="showPassword ? 'Sembunyi' : 'Lihat'"></span>
                            </button>
                        </div>
                    </label>

                    <label class="block">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-700">Instansi / UMKM</span>
                        <input name="instansi" value="{{ old('instansi', $editingUser?->instansi) }}" class="mt-1.5 w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-bold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden">
                    </label>

                    <label class="block">
                        <span class="text-xs font-black uppercase tracking-wider text-slate-700">Nomor HP / WhatsApp</span>
                        <input name="no_hp" value="{{ old('no_hp', $editingUser?->no_hp) }}" class="mt-1.5 w-full rounded-2xl border-2 border-slate-900 bg-slate-50 px-3.5 py-2 text-sm font-bold text-slate-900 placeholder:text-slate-400 shadow-[2px_2px_0px_0px_#0f172a] focus:bg-white focus:outline-hidden">
                    </label>

                    <div class="md:col-span-2 flex justify-end pt-2">
                        <button type="submit" class="rounded-2xl border-2 border-slate-900 bg-blue-600 hover:bg-blue-500 px-6 py-2.5 text-xs sm:text-sm font-black text-white shadow-[3px_3px_0px_0px_#0f172a] hover:translate-x-[-1px] hover:translate-y-[-1px] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all">
                            {{ $editingUser ? 'Perbarui Akun' : 'Simpan Akun Baru' }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- List Summary Card -->
            <div class="rounded-3xl border-2 border-slate-900 bg-white p-6 sm:p-7 shadow-[4px_4px_0px_0px_#0f172a]">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-black text-slate-900">Daftar Akun Pengguna</h2>
                    <span class="rounded-full border-2 border-slate-900 bg-sky-200 px-3 py-0.5 text-xs font-black text-slate-900 shadow-[1px_1px_0px_0px_#0f172a]">
                        {{ $users->count() }} Akun
                    </span>
                </div>

                <div class="space-y-3">
                    @foreach ($users as $user)
                        @php
                            $roleBadge = match($user->role) {
                                'admin' => 'bg-amber-300 text-slate-950',
                                'mentor' => 'bg-emerald-300 text-slate-950',
                                default => 'bg-sky-200 text-slate-950',
                            };
                        @endphp
                        <div class="rounded-2xl border-2 border-slate-900 bg-slate-50 p-4 shadow-[2px_2px_0px_0px_#0f172a]">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-black text-sm text-slate-900 truncate">{{ $user->name }}</h4>
                                        <span class="rounded-full border border-slate-900 {{ $roleBadge }} px-2 py-0.2 text-[9px] font-black uppercase">
                                            {{ $user->role }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 font-semibold truncate">{{ $user->email }}</p>
                                    @if ($user->instansi)
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $user->instansi }}</p>
                                    @endif
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <a href="{{ route('admin.akun.index', ['edit' => $user->id]) }}" class="rounded-xl border-2 border-slate-900 bg-sky-300 hover:bg-sky-200 px-2.5 py-1 text-xs font-black text-slate-900 shadow-[1px_1px_0px_0px_#0f172a]">Edit</a>
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.akun.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-xl border-2 border-slate-900 bg-rose-400 hover:bg-rose-300 px-2.5 py-1 text-xs font-black text-slate-950 shadow-[1px_1px_0px_0px_#0f172a]">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if (method_exists($users, 'links'))
                    <div class="mt-5">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
</x-layouts.app>
