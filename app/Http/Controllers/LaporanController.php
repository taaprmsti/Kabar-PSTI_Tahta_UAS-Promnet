<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function dashboardMahasiswa(Request $request)
    {
        $userId = Auth::id();
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Laporan::where('user_id', $userId);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $laporans = $query->latest()->paginate(5)->withQueryString();

        $totalLaporan = Laporan::where('user_id', $userId)->count();
        $laporanMenunggu = Laporan::where('user_id', $userId)->where('status', 'menunggu')->count();
        $laporanDiproses = Laporan::where('user_id', $userId)->where('status', 'diproses')->count();
        $laporanSelesai = Laporan::where('user_id', $userId)->where('status', 'selesai')->count();

        return view('mahasiswa.dashboard', compact(
            'laporans',
            'totalLaporan',
            'laporanMenunggu',
            'laporanDiproses',
            'laporanSelesai'
        ));
    }

    public function create()
    {
        return view('mahasiswa.buat-laporan');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'bukti_foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $pathFoto = null;
        if ($request->hasFile('bukti_foto')) {
            $pathFoto = $request->file('bukti_foto')->store('bukti_laporan', 'public');
        }

        Laporan::create([
            'user_id' => Auth::id(),
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'deskripsi' => $validated['deskripsi'],
            'bukti_foto' => $pathFoto,
            'status' => 'menunggu',
        ]);

        return redirect()->route('mahasiswa.dashboard')->with('success', 'Laporan berhasil dikirim!');
    }

    public function edit(Laporan $laporan)
    {
        if ($laporan->user_id !== Auth::id() || $laporan->status !== 'menunggu') {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Laporan tidak dapat diedit.');
        }

        return view()->file(
            resource_path('views/mahasiswa/edit.laporan.blade.php'),
            compact('laporan')
        );
    }

    public function update(Request $request, Laporan $laporan)
    {
        if ($laporan->user_id !== Auth::id() || $laporan->status !== 'menunggu') {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Laporan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'bukti_foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('bukti_foto')) {
            if ($laporan->bukti_foto) {
                Storage::disk('public')->delete($laporan->bukti_foto);
            }
            $laporan->bukti_foto = $request->file('bukti_foto')->store('bukti_laporan', 'public');
        }

        $laporan->judul = $validated['judul'];
        $laporan->kategori = $validated['kategori'];
        $laporan->deskripsi = $validated['deskripsi'];
        $laporan->save();

        return redirect()->route('mahasiswa.dashboard')->with('success', 'Laporan berhasil diperbarui!');
    }

    public function destroy(Laporan $laporan)
    {
        $user = Auth::user();

        if ($user->peran === 'admin') {
            if ($laporan->bukti_foto) {
                Storage::disk('public')->delete($laporan->bukti_foto);
            }
            $laporan->delete();
            return back()->with('success', 'Laporan berhasil dihapus oleh Admin.');
        }

        if ($laporan->user_id === $user->id && $laporan->status === 'menunggu') {
            if ($laporan->bukti_foto) {
                Storage::disk('public')->delete($laporan->bukti_foto);
            }
            $laporan->delete();
            return back()->with('success', 'Laporan berhasil dihapus.');
        }

        return back()->with('error', 'Anda tidak memiliki izin menghapus laporan ini.');
    }

    public function dashboardAdmin(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Laporan::with('user');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('nama', 'like', "%{$search}%")
                            ->orWhere('nim', 'like', "%{$search}%");
                    });
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $laporans = $query->latest()->paginate(5)->withQueryString();

        $totalLaporan = Laporan::count();
        $laporanMenunggu = Laporan::where('status', 'menunggu')->count();
        $laporanDiproses = Laporan::where('status', 'diproses')->count();
        $laporanSelesai = Laporan::where('status', 'selesai')->count();

        return view('admin.dashboard', compact(
            'laporans',
            'totalLaporan',
            'laporanMenunggu',
            'laporanDiproses',
            'laporanSelesai'
        ));
    }

    public function updateStatus(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
            'tanggapan_admin' => 'nullable|string|max:1000',
        ]);

        $laporan->update($validated);

        return back()->with('success', 'Status dan tanggapan laporan berhasil diperbarui.');
    }
}