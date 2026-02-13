<?php

namespace App\Http\Controllers;

use App\LogKeluarMasuk;
use App\Karyawan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogKeluarMasukController extends Controller
{
    public function index(Request $request)
    {
        $karyawan = Karyawan::orderBy('nama_karyawan', 'ASC')->get();

        $log = LogKeluarMasuk::with(['karyawan', 'user'])
            ->when($request->filled('tanggal'), function ($q) use ($request) {
                $q->where('tanggal', $request->tanggal);
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->filled('karyawan_id'), function ($q) use ($request) {
                $q->where('karyawan_id', $request->karyawan_id);
            })
            ->orderBy('tanggal', 'DESC')
            ->orderBy('jam', 'DESC')
            ->get();

        return view('log.index', compact('log', 'karyawan'));
    }

    public function create()
    {
        $karyawan = Karyawan::where('status_karyawan', 'Aktif')
            ->orderBy('nama_karyawan', 'ASC')
            ->get();

        return view('log.create', compact('karyawan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'status' => 'required|in:Masuk,Keluar',
            'keterangan' => 'nullable|string|max:255'
        ]);

        LogKeluarMasuk::create([
            'karyawan_id' => $request->karyawan_id,
            'user_id' => Auth::id(),
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('log.index')
            ->with('success', 'Log berhasil ditambahkan!');
    }

    public function show($id)
    {
        $log = LogKeluarMasuk::with(['karyawan', 'user'])->findOrFail($id);
        return view('log.show', compact('log'));
    }

    public function edit($id)
    {
        $log = LogKeluarMasuk::with(['karyawan', 'user'])->findOrFail($id);

        // untuk edit: boleh tampilkan semua karyawan (aktif + nonaktif)
        // supaya log lama tetap bisa diedit walau karyawan sudah nonaktif
        $karyawan = Karyawan::orderBy('nama_karyawan', 'ASC')->get();

        return view('log.edit', compact('log', 'karyawan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:karyawans,id',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'status' => 'required|in:Masuk,Keluar',
            'keterangan' => 'nullable|string|max:255'
        ]);

        $log = LogKeluarMasuk::findOrFail($id);

        $log->update([
            'karyawan_id' => $request->karyawan_id,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('log.index')
            ->with('success', 'Log berhasil diupdate!');
    }

    public function destroy($id)
    {
        $log = LogKeluarMasuk::findOrFail($id);
        $log->delete();

        return redirect()->route('log.index')
            ->with('success', 'Log berhasil dihapus!');
    }
}