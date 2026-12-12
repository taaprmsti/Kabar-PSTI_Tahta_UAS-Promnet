@extends('layouts.windmill')

@section('title', 'Profil Saya - KABAR PSTI')

@section('content')
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Pengaturan Profil Pengguna
    </h2>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm font-medium text-green-700 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 mb-6 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-800 dark:text-red-200">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="max-w-2xl px-6 py-5 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                        NIM / ID Pengguna
                    </label>
                    <input type="text" value="{{ $user->nim }}" disabled
                        class="block w-full mt-1 text-sm text-gray-500 bg-gray-100 border-gray-300 rounded-md cursor-not-allowed dark:bg-gray-700 dark:text-gray-400" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Peran Akun
                    </label>
                    <input type="text" value="{{ strtoupper($user->peran) }}" disabled
                        class="block w-full mt-1 text-sm text-gray-500 bg-gray-100 border-gray-300 rounded-md cursor-not-allowed dark:bg-gray-700 dark:text-gray-400" />
                </div>
            </div>

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $user->nama) }}" required
                    class="block w-full mt-1 text-sm rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" />
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Alamat Email <span class="text-red-500">*</span>
                </label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="block w-full mt-1 text-sm rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" />
            </div>

            <div>
                <label for="nomor_hp" class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                    Nomor WhatsApp / HP
                </label>
                <input type="text" id="nomor_hp" name="nomor_hp" value="{{ old('nomor_hp', $user->nomor_hp) }}"
                    placeholder="Contoh: 081234567890"
                    class="block w-full mt-1 text-sm rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" />
            </div>

            <hr class="my-4 border-gray-200 dark:border-gray-700" />

            <p class="text-xs text-gray-500 dark:text-gray-400">
                Kosongkan kolom password di bawah ini jika tidak ingin mengganti password.
            </p>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Password Baru
                    </label>
                    <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
                        class="block w-full mt-1 text-sm rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        placeholder="Ulangi password baru"
                        class="block w-full mt-1 text-sm rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" />
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4">
                <a href="{{ $user->peran === 'admin' ? route('admin.sementara') : route('mahasiswa.dashboard') }}"
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300">
                    Kembali ke Dashboard
                </a>
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
@endsection