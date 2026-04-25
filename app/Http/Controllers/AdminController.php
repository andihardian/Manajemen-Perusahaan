<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_pengajuan' => Pengajuan::count(),
            'pending'         => Pengajuan::where('status', 'pending')->count(),
            'disetujui'       => Pengajuan::where('status', 'disetujui')->count(),
            'ditolak'         => Pengajuan::where('status', 'ditolak')->count(),
            'total_pegawai'   => User::where('role', 'pegawai')->count(),
        ];

        $pengajuanTerbaru = Pengajuan::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pengajuanTerbaru'));
    }

    // Kelola Pengajuan
    public function indexPengajuan(Request $request)
    {
        $query = Pengajuan::with('user')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $pengajuans = $query->paginate(10)->withQueryString();

        return view('admin.pengajuan.index', compact('pengajuans'));
    }

    public function showPengajuan(Pengajuan $pengajuan)
    {
        $pengajuan->load('user');
        return view('admin.pengajuan.show', compact('pengajuan'));
    }

    public function approvePengajuan(Pengajuan $pengajuan)
    {
        $pengajuan->update(['status' => 'disetujui']);

        return redirect()->route('admin.pengajuan.index')
            ->with('success', 'Pengajuan berhasil disetujui.');
    }

    public function rejectPengajuan(Pengajuan $pengajuan)
    {
        $pengajuan->update(['status' => 'ditolak']);

        return redirect()->route('admin.pengajuan.index')
            ->with('success', 'Pengajuan berhasil ditolak.');
    }

    // Kelola Pegawai
    public function indexPegawai()
    {
        $pegawais = User::where('role', 'pegawai')->latest()->paginate(10);
        return view('admin.pegawai.index', compact('pegawais'));
    }

    public function createPegawai()
    {
        return view('admin.pegawai.create');
    }

    public function storePegawai(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => 'pegawai',
        ]);

        return redirect()->route('admin.pegawai.index')
            ->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function editPegawai(User $pegawai)
    {
        abort_if($pegawai->isAdmin(), 403);
        return view('admin.pegawai.edit', compact('pegawai'));
    }

    public function updatePegawai(Request $request, User $pegawai)
    {
        abort_if($pegawai->isAdmin(), 403);

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $pegawai->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = $request->only('name', 'email');

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $pegawai->update($data);

        return redirect()->route('admin.pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function destroyPegawai(User $pegawai)
    {
        abort_if($pegawai->isAdmin(), 403);
        $pegawai->delete();

        return redirect()->route('admin.pegawai.index')
            ->with('success', 'Pegawai berhasil dihapus.');
    }
}