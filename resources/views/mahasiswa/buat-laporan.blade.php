@extends('layouts.windmill')

@section('title', 'Buat Laporan Baru - KABAR PSTI')

@section('content')
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Buat Aspirasi / Pengaduan Baru
    </h2>

    @if ($errors->any())
        <div class="p-4 mb-4 text-sm text-red-700 bg-red-100 rounded-lg dark:bg-red-800 dark:text-red-200">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="px-6 py-6 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <form action="{{ route('mahasiswa.laporan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">Judul Laporan</span>
                <input type="text" name="judul" value="{{ old('judul') }}" required
                    placeholder="Contoh: Proyektor Ruang Kelas 2B Mati"
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 form-input" />
            </label>

            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">Kategori</span>
                <select name="kategori" required
                    class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Akademik & Perkuliahan" {{ old('kategori') == 'Akademik & Perkuliahan' ? 'selected' : '' }}>Akademik & Perkuliahan</option>
                    <option value="Fasilitas & Sarana" {{ old('kategori') == 'Fasilitas & Sarana' ? 'selected' : '' }}>
                        Fasilitas & Sarana</option>
                    <option value="Kemahasiswaan & Organisasi" {{ old('kategori') == 'Kemahasiswaan & Organisasi' ? 'selected' : '' }}>Kemahasiswaan & Organisasi</option>
                    <option value="Layanan Administrasi" {{ old('kategori') == 'Layanan Administrasi' ? 'selected' : '' }}>
                        Layanan Administrasi</option>
                    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </label>

            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">Deskripsi Detail</span>
                <textarea name="deskripsi" rows="4" required
                    placeholder="Jelaskan kronologi, lokasi, atau detail aspirasi/pengaduan secara lengkap..."
                    class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-textarea focus:border-purple-400 focus:outline-none focus:shadow-outline-purple">{{ old('deskripsi') }}</textarea>
            </label>

            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400">Foto Bukti Pendukung (Opsional, JPG/PNG maks. 2MB)</span>
                <input type="file" name="bukti_foto" accept="image/png,image/jpeg"
                    class="block w-full mt-1 text-sm text-gray-700 dark:text-gray-300" />
            </label>

            <div class="flex items-center space-x-3 pt-2">
                <button type="submit"
                    class="px-5 py-2.5 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    Kirim Laporan
                </button>
                <a href="{{ route('mahasiswa.dashboard') }}"
                    class="px-4 py-2.5 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection