@extends('layouts.windmill')

@section('title', 'Panduan Pelaporan - KABAR PSTI')

@section('content')
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Panduan Penyampaian Aspirasi & Pengaduan
    </h2>

    <div class="px-6 py-6 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <p class="mb-4 text-sm text-gray-600 dark:text-gray-300">
            Halo, <strong>{{ Auth::user()->name }}</strong>. Sebelum mengakses Dashboard dan mengirimkan laporan, harap
            pahami ketentuan berikut:
        </p>
        <ul class="mb-6 space-y-2 text-sm text-gray-600 list-disc list-inside dark:text-gray-300">
            <li>Sampaikan aspirasi, saran, atau keluhan secara jelas, objektif, dan sopan.</li>
            <li>Lampirkan foto bukti pendukung jika laporan berkaitan dengan fasilitas atau kejadian tertentu.</li>
            <li>Pantau perkembangan tindak lanjut laporan langsung melalui tabel status di Dashboard.</li>
        </ul>

        <form action="{{ route('mahasiswa.panduan.setuju') }}" method="POST">
            @csrf
            <button type="submit"
                class="px-5 py-2.5 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                Saya Memahami & Setuju, Lanjut ke Dashboard &rarr;
            </button>
        </form>
    </div>
@endsection