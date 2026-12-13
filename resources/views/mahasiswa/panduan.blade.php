@extends('layouts.windmill')

@section('title', 'Panduan Pelaporan - KABAR PSTI')

@section('content')
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Panduan Penyampaian Aspirasi & Pengaduan
    </h2>

    <div class="p-6 mb-8 bg-white rounded-xl shadow-md dark:bg-gray-800 sm:p-8">
        <p class="mb-6 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
            Halo, <span class="font-semibold text-gray-800 dark:text-gray-100">{{ auth()->user()->name }}</span>.
            Sebelum mengakses Dashboard dan mengirimkan laporan, harap pahami ketentuan berikut:
        </p>
        <ul class="mb-6 space-y-2 text-sm text-gray-600 list-disc list-inside dark:text-gray-300">
            <li>Sampaikan aspirasi, saran, atau keluhan secara jelas, objektif, dan sopan.</li>
            <li>Lampirkan foto bukti pendukung jika laporan berkaitan dengan fasilitas atau kejadian tertentu.</li>
            <li>Pantau perkembangan tindak lanjut laporan langsung melalui tabel status di Dashboard.</li>
            <li>Jika Darurat, kirim laporan dan lanjut ke eskalasi WhatsApp agar segera di tangani</li>
        </ul>
    </div>

    <h3 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Standar Operasional Prosedur (SOP) Penanganan Laporan
    </h3>

    <div class="p-6 mb-8 bg-white rounded-xl shadow-md dark:bg-gray-800 sm:p-8">
        <p class="mb-6 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
            Halo, <span class="font-semibold text-gray-800 dark:text-gray-100">{{ auth()->user()->name }}</span>.
            Harap pahami SOP dari kami dengan ketentuan sebagai berikut:
        </p>
        <ul class="mb-6 space-y-2 text-sm text-gray-600 list-disc list-inside dark:text-gray-300">
            <li>1. Jam Operasional Admin: Senin–Jumat, pukul 08.00–16.00 WIB (tidak termasuk hari libur nasional dan cuti
                bersama). Laporan yang masuk di luar jam operasional tetap tercatat di sistem dan mulai ditinjau pada hari
                kerja berikutnya.</li>
            <li>2. Estimasi Waktu Respons (SLA): Verifikasi awal dan pembaruan status pertama dilakukan maksimal 1×24 jam
                pada hari kerja. Waktu penyelesaian menyesuaikan tingkat urgensi dan koordinasi dengan pihak terkait.</li>
            <li>3. Kelengkapan & Validitas Laporan: Laporan wajib mencantumkan kronologi atau usulan yang jelas serta bukti
                foto yang relevan dan terbaca (jika berkaitan dengan fasilitas atau kejadian tertentu). Laporan tanpa
                informasi yang memadai dapat diminta perbaikan sebelum diproses.</li>
            <li>4. Pembaruan Status & Eskalasi WhatsApp: Perkembangan penanganan diperbarui secara berkala melalui tabel
                status di Dashboard. Eskalasi melalui WhatsApp admin hanya digunakan untuk laporan mendesak atau jika belum
                ada pembaruan status lebih dari 2×24 jam pada hari kerja.</li>
            <li>5. Kerahasiaan & Etika: Identitas pelapor dan isi laporan dijaga kerahasiaannya serta hanya digunakan untuk
                keperluan tindak lanjut. Laporan yang mengandung unsur SARA, ujaran kebencian, fitnah, atau data pribadi
                pihak lain tanpa izin tidak akan diproses.</li>
        </ul>

        @php
            $waNumber = '6281234567890'; // ganti dengan nomor admin (awalan 62, tanpa + atau 0)
            $waDisplay = '0812-3456-7890';
            $waTemplate = "Halo Admin KABAR PSTI, saya ingin menindaklanjuti laporan berikut:\n"
                . "- Nama: " . auth()->user()->name . "\n"
                . "- ID / Judul Laporan: [Isi ID / Judul]\n"
                . "- Tanggal Pengajuan: [Isi Tanggal]\n"
                . "- Status Terakhir: [Isi Status]\n"
                . "- Alasan Eskalasi: [Mendesak / Belum ada pembaruan > 2x24 jam hari kerja]\n\n"
                . "Terima kasih.";
        @endphp

        <div class="p-4 mt-4 bg-white border border-gray-200 rounded-lg dark:bg-gray-800 dark:border-gray-600">
            <p class="mb-2 text-sm text-gray-700 dark:text-gray-200">
                <span class="font-semibold">Nomor WhatsApp Admin (Darurat):</span> {{ $waDisplay }}
            </p>

            <label for="wa-template"
                class="block mb-1 text-xs font-semibold tracking-wide text-gray-500 uppercase dark:text-gray-400">
                Template Chat Eskalasi
            </label>
            <textarea id="wa-template" rows="7" readonly
                class="w-full p-3 text-xs leading-relaxed text-gray-700 border border-gray-200 rounded-lg bg-gray-50 dark:bg-gray-900 dark:text-gray-200 dark:border-gray-600 focus:outline-none">{{ $waTemplate }}</textarea>

            <div class="flex flex-wrap items-center mt-3"
                style="display: flex; align-items: center; width: 100%; margin-top: 12px;">
                <button type="button"
                    onclick="navigator.clipboard.writeText(document.getElementById('wa-template').value); this.textContent = 'Template Tersalin';"
                    class="px-3 py-1.5 mr-3 text-xs font-medium text-purple-700 bg-purple-100 rounded-lg hover:bg-purple-200 focus:outline-none">
                    Salin Template
                </button>
                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waTemplate) }}" target="_blank"
                    rel="noopener noreferrer"
                    class="text-xs font-medium text-purple-600 hover:underline dark:text-purple-400">
                    Buka di WhatsApp
                </a>
                <form action="{{ route('mahasiswa.panduan.setuju') }}" method="POST" style="margin-left: auto;">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                        Saya Memahami, Lanjut ke Dashboard
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection