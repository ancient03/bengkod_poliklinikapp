<x-layouts.app title="Profile & Ganti Password">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Profile Pengguna
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Informasi Akun --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200 h-fit">
            <div class="card-body p-6">
                <h3 class="text-lg font-bold text-slate-800 mb-4">
                    Informasi Akun
                </h3>

                <div class="space-y-3 text-sm">
                    <div>
                        <span class="text-slate-400 block">Nama</span>
                        <span class="font-semibold text-slate-800">{{ $user->nama ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Email</span>
                        <span class="font-semibold text-slate-800">{{ $user->email }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block">Role</span>
                        <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-semibold uppercase bg-indigo-100 text-indigo-700">
                            {{ $user->role }}
                        </span>
                    </div>
                    @if ($user->role === 'pasien' && $user->no_rm)
                        <div>
                            <span class="text-slate-400 block">Nomor Rekam Medis</span>
                            <span class="font-semibold text-slate-800">{{ $user->no_rm }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Form Ganti Password --}}
        <div class="lg:col-span-2 card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-8">
                <h3 class="text-lg font-bold text-slate-800 mb-1">
                    Ganti Password
                </h3>
                <p class="text-sm text-slate-500 mb-6">
                    Masukkan password lama dan password baru untuk memperbarui keamanan akun Anda.
                </p>

                <form action="{{ route('profile.password.update') }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div class="mb-5">
                        <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Lama <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="current_password" name="current_password"
                            placeholder="Masukkan password lama..."
                            class="w-full px-4 py-2.5 border-2 rounded-lg focus:border-primary focus:outline-none @error('current_password') border-red-500 @enderror">
                        @error('current_password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="mb-5">
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="password" name="password"
                            placeholder="Minimal 6 karakter..."
                            class="w-full px-4 py-2.5 border-2 rounded-lg focus:border-primary focus:outline-none @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div class="mb-8">
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">
                            Konfirmasi Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Ulangi password baru..."
                            class="w-full px-4 py-2.5 border-2 rounded-lg focus:border-primary focus:outline-none @error('password_confirmation') border-red-500 @enderror">
                        @error('password_confirmation')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary/90 text-white font-semibold text-sm transition">
                            <i class="fas fa-key mr-1"></i>
                            Simpan Password Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

</x-layouts.app>
