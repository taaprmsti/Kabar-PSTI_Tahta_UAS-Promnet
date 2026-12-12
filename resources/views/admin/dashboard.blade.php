@extends('layouts.windmill')

@section('title', 'Dashboard Admin - KABAR PSTI')

@section('content')
    <h2 class="my-6 text-2xl font-semibold text-gray-700 dark:text-gray-200">
        Dashboard Admin — KABAR PSTI
    </h2>

    @if (session('success'))
        <div class="p-4 mb-6 text-sm font-medium text-green-700 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 mb-6 text-sm font-medium text-red-700 bg-red-100 rounded-lg dark:bg-red-800 dark:text-red-200">
            {{ session('error') }}
        </div>
    @endif

    <!-- Statistik Kartu -->
    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-4">
        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                    <path fill-rule="evenodd"
                        d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Laporan Masuk</p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $totalLaporan ?? 0 }}</p>
            </div>
        </div>

        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <div class="p-3 mr-4 text-orange-500 bg-orange-100 rounded-full dark:text-orange-100 dark:bg-orange-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Menunggu Verifikasi</p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $laporanMenunggu ?? 0 }}</p>
            </div>
        </div>

        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Sedang Diproses</p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $laporanDiproses ?? 0 }}</p>
            </div>
        </div>

        <div class="flex items-center p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800">
            <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                        clip-rule="evenodd"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Selesai Ditindaklanjuti</p>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $laporanSelesai ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Bar Pencarian & Filter Data -->
    <div class="p-4 mb-6 bg-white rounded-lg shadow-xs dark:bg-gray-800">
        <form action="{{ route('admin.sementara') }}" method="GET" style="gap: 12px;"
            class="grid md:grid-cols-12 md:items-center">
            <div class="md:col-span-6">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Cari judul, kategori, nama, atau NIM..."
                    class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple" />
            </div>
            <div class="md:col-span-3">
                <select name="status"
                    class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-md dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            <div class="flex md:col-span-3" style="gap: 8px;">
                <button type="submit"
                    class="w-full px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                    Cari
                </button>
                @if (request('search') || request('status'))
                    <a href="{{ route('admin.sementara') }}"
                        class="px-3 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <h4 class="mb-4 text-lg font-semibold text-gray-600 dark:text-gray-300">
        Daftar Aspirasi & Pengaduan Mahasiswa
    </h4>
    <div class="w-full overflow-hidden rounded-lg shadow-xs mb-8">
        <div class="w-full overflow-x-auto">
            <table class="w-full whitespace-no-wrap">
                <thead>
                    <tr
                        class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                        <th class="px-4 py-3">Pelapor</th>
                        <th class="px-4 py-3">Judul & Detail</th>
                        <th class="px-4 py-3">Bukti</th>
                        <th class="px-4 py-3">Tindak Lanjut & Status</th>
                        <th class="px-4 py-3">Aksi & Eskalasi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y dark:divide-gray-700 dark:bg-gray-800">
                    @forelse ($laporans ?? [] as $laporan)
                        @php
                            $namaPelapor = $laporan->user->nama ?? ($laporan->user->name ?? 'Mahasiswa');
                            $nimPelapor = $laporan->user->nim ?? '-';
                            $pesanWa = urlencode(
                                "*[ESKALASI LAPORAN KABAR PSTI]*\n" .
                                "• Pelapor: {$namaPelapor} ({$nimPelapor})\n" .
                                "• Kategori: {$laporan->kategori}\n" .
                                "• Judul: {$laporan->judul}\n" .
                                "• Status: " . strtoupper($laporan->status) . "\n" .
                                "• Detail: {$laporan->deskripsi}"
                            );
                        @endphp
                        <tr class="text-gray-700 dark:text-gray-400 align-top">
                            <td class="px-4 py-3 text-sm">
                                <p class="font-semibold">{{ $namaPelapor }}</p>
                                <p class="text-xs text-gray-500">NIM: {{ $nimPelapor }}</p>
                                <p class="text-xs text-gray-500">{{ $laporan->created_at->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm max-w-xs whitespace-normal">
                                <span class="px-2 py-0.5 text-xs font-semibold text-purple-700 bg-purple-100 rounded-full">
                                    {{ $laporan->kategori }}
                                </span>
                                <p class="mt-1 font-semibold text-gray-800 dark:text-gray-200">{{ $laporan->judul }}</p>
                                <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">{{ $laporan->deskripsi }}</p>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if ($laporan->bukti_foto)
                                    <a href="{{ asset('storage/' . $laporan->bukti_foto) }}" target="_blank"
                                        class="text-purple-600 underline">Lihat Foto</a>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                <form action="{{ route('admin.laporan.update', $laporan->id) }}" method="POST"
                                    class="flex flex-col" style="gap: 8px;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status"
                                        class="block w-full px-2 py-1 text-xs border border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600">
                                        <option value="menunggu" {{ $laporan->status === 'menunggu' ? 'selected' : '' }}>
                                            Menunggu</option>
                                        <option value="diproses" {{ $laporan->status === 'diproses' ? 'selected' : '' }}>
                                            Diproses</option>
                                        <option value="selesai" {{ $laporan->status === 'selesai' ? 'selected' : '' }}>
                                            Selesai</option>
                                    </select>
                                    <input type="text" name="tanggapan_admin" value="{{ $laporan->tanggapan_admin }}"
                                        placeholder="Tulis tanggapan untuk mahasiswa..."
                                        class="block w-full px-2 py-1 text-xs border border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600" />
                                    <button type="submit"
                                        class="px-3 py-1 text-xs font-medium text-white bg-purple-600 rounded hover:bg-purple-700">
                                        Simpan Perubahan
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-sm whitespace-nowrap">
                                <div class="flex flex-col" style="gap: 8px;">
                                    <a href="https://wa.me/?text={{ $pesanWa }}" target="_blank" rel="noopener noreferrer"
                                        style="background-color: #16a34a; color: #ffffff;"
                                        class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-semibold leading-4 rounded-lg hover:opacity-90 focus:outline-none">
                                        Eskalasi WA &rarr;
                                    </a>

                                    <form action="{{ route('admin.laporan.destroy', $laporan->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus laporan ini secara permanen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-full px-3 py-1.5 text-xs font-medium leading-4 text-white transition-colors duration-150 bg-red-600 border border-transparent rounded-lg hover:bg-red-700 focus:outline-none">
                                            Hapus Laporan
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="text-gray-700 dark:text-gray-400">
                            <td colspan="5" class="px-4 py-6 text-sm text-center text-gray-500">
                                Tidak ada laporan yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($laporans instanceof \Illuminate\Pagination\LengthAwarePaginator && $laporans->hasPages())
            <div style="gap: 12px;"
                class="flex flex-col items-center justify-between px-4 py-3 text-xs font-semibold tracking-wide text-gray-500 border-t sm:flex-row dark:border-gray-700 bg-gray-50 dark:text-gray-400 dark:bg-gray-800">
                <span>
                    Menampilkan {{ $laporans->firstItem() }}–{{ $laporans->lastItem() }} dari {{ $laporans->total() }} laporan
                </span>

                <nav aria-label="Navigasi halaman" class="flex flex-wrap items-center" style="gap: 8px;">
                    @if ($laporans->onFirstPage())
                        <span class="px-3 py-1 text-gray-400 bg-gray-100 rounded-md cursor-not-allowed dark:bg-gray-700">
                            &laquo; Prev
                        </span>
                    @else
                        <a href="{{ $laporans->previousPageUrl() }}"
                            class="px-3 py-1 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600">
                            &laquo; Prev
                        </a>
                    @endif

                    @foreach ($laporans->getUrlRange(1, $laporans->lastPage()) as $page => $url)
                        @if ($page == $laporans->currentPage())
                            <span class="px-3 py-1 text-white bg-purple-600 rounded-md">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                                class="px-3 py-1 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    @if ($laporans->hasMorePages())
                        <a href="{{ $laporans->nextPageUrl() }}"
                            class="px-3 py-1 text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-200 dark:border-gray-600">
                            Next &raquo;
                        </a>
                    @else
                        <span class="px-3 py-1 text-gray-400 bg-gray-100 rounded-md cursor-not-allowed dark:bg-gray-700">
                            Next &raquo;
                        </span>
                    @endif
                </nav>
            </div>
        @endif
    </div>
@endsection