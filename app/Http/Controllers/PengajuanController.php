<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $stats = [
            'total'     => $user->pengajuans()->count(),
            'pending'   => $user->pengajuans()->where('status', 'pending')->count(),
            'disetujui' => $user->pengajuans()->where('status', 'disetujui')->count(),
            'ditolak'   => $user->pengajuans()->where('status', 'ditolak')->count(),
        ];

        $riwayat = $user->pengajuans()->latest()->take(5)->get();

        return view('pegawai.dashboard', compact('stats', 'riwayat'));
    }

    public function index()
    {
        $pengajuans = Auth::user()
            ->pengajuans()
            ->latest()
            ->paginate(10);

        return view('pegawai.pengajuan.index', compact('pengajuans'));
    }

    public function create()
    {
        return view('pegawai.pengajuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis'           => 'required|in:cuti,pelatihan',
            'keterangan'      => 'required|string|max:1000',
            'tanggal_mulai'   => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        Auth::user()->pengajuans()->create([
            'jenis'           => $request->jenis,
            'keterangan'      => $request->keterangan,
            'tanggal_mulai'   => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status'          => 'pending',
        ]);

        return redirect()->route('pegawai.pengajuan.index')
            ->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function show(Pengajuan $pengajuan)
    {
        abort_if($pengajuan->user_id !== Auth::id(), 403);

        return view('pegawai.pengajuan.show', compact('pengajuan'));
    }

    public function edit(Pengajuan $pengajuan)
    {
        abort_if($pengajuan->user_id !== Auth::id(), 403);
        abort_if(!$pengajuan->isPending(), 403, 'Hanya pengajuan pending yang bisa diedit.');

        return view('pegawai.pengajuan.edit', compact('pengajuan'));
    }

    public function update(Request $request, Pengajuan $pengajuan)
    {
        abort_if($pengajuan->user_id !== Auth::id(), 403);
        abort_if(!$pengajuan->isPending(), 403);

        $request->validate([
            'jenis'           => 'required|in:cuti,pelatihan',
            'keterangan'      => 'required|string|max:1000',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $pengajuan->update($request->only(
            'jenis', 'keterangan', 'tanggal_mulai', 'tanggal_selesai'
        ));

        return redirect()->route('pegawai.pengajuan.index')
            ->with('success', 'Pengajuan berhasil diperbarui.');
    }

    public function destroy(Pengajuan $pengajuan)
    {
        abort_if($pengajuan->user_id !== Auth::id(), 403);
        abort_if(!$pengajuan->isPending(), 403, 'Hanya pengajuan pending yang bisa dihapus.');

        $pengajuan->delete();

        return redirect()->route('pegawai.pengajuan.index')
            ->with('success', 'Pengajuan berhasil dihapus.');
    }
}