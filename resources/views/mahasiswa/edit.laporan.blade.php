@extends('layouts.windmill')

@section('title', 'Edit Laporan - KABAR PSTI')

@section('content')
<h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
    Edit Laporan Aspirasi / Pengaduan
</h2>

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
    <form action="{{ route('mahasiswa.laporan.update', $laporan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="judul" class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                Judul Laporan <span class="text-red-500">*</span>
            </label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $laporan->judul) }}" required
                   class="block w-full mt-1 text-sm rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" />
        </div>

        <div>
            <label for="kategori" class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                Kategori <span class="text-red-500">*</span>
            </label>
            <select id="kategori" name="kategori" required
                    class="block w-full mt-1 text-sm rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple">
                @foreach (['Sarana & Prasarana', 'Akademik & Perkuliahan', 'Layanan Kemahasiswaan', 'Aspirasi Program Studi', 'Lainnya'] as $kat)
                    <option value="{{ $kat }}" {{ old('kategori', $laporan->kategori) === $kat ? 'selected' : '' }}>
                        {{ $kat }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="deskripsi" class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                Detail Laporan <span class="text-red-500">*</span>
            </label>
            <textarea id="deskripsi" name="deskripsi" rows="4" required
                      class="block w-full mt-1 text-sm rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple">{{ old('deskripsi', $laporan->deskripsi) }}</textarea>
        </div>

        <div>
            <label for="bukti_foto" class="block text-sm font-medium text-gray-700 dark:text-gray-400">
                Ganti Bukti Foto (Opsional, Maks. 2MB)
            </label>
            @if ($laporan->bukti_foto)
                <p class="mt-1 mb-2 text-xs text-gray-500">
                    Foto saat ini: <a href="{{ asset('storage/' . $laporan->bukti_foto) }}" target="_blank" class="text-purple-600 underline">Lihat Foto Lama</a>
                </p>
            @endif
            <input type="file" id="bukti_foto" name="bukti_foto" accept="image/*"
                   class="block w-full mt-1 text-sm text-gray-700 dark:text-gray-300" />
        </div>

        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('mahasiswa.dashboard') }}"
               class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection