<?php

namespace App\Http\Controllers;

use App\Karyawan;
use App\Departemen;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = Karyawan::with('departemen')->latest()->get();
        return view('karyawan.index', compact('karyawan'));
    }

    public function create()
    {
        $departemen = Departemen::orderBy('nama_departemen', 'ASC')->get();
        return view('karyawan.create', compact('departemen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_karyawan' => 'required|string|max:100',
            'nik' => 'required|string|max:30|unique:karyawans,nik',
            'jabatan' => 'required|string|max:100',
            'departemen_id' => 'required|exists:departemens,id',
            'no_hp' => 'nullable|string|max:30',
            'alamat' => 'nullable|string',
            'status_karyawan' => 'required|in:Aktif,Nonaktif'
        ]);

        Karyawan::create([
            'nama_karyawan' => $request->nama_karyawan,
            'nik' => $request->nik,
            'jabatan' => $request->jabatan,
            'departemen_id' => $request->departemen_id,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'status_karyawan' => $request->status_karyawan,
        ]);

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan!');
    }

    public function show($id)
    {
        $karyawan = Karyawan::with('departemen')->findOrFail($id);
        return view('karyawan.show', compact('karyawan'));
    }

    public function edit($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $departemen = Departemen::orderBy('nama_departemen', 'ASC')->get();

        return view('karyawan.edit', compact('karyawan', 'departemen'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::findOrFail($id);

        $request->validate([
            'nama_karyawan' => 'required|string|max:100',
            'nik' => 'required|string|max:30|unique:karyawans,nik,' . $karyawan->id,
            'jabatan' => 'required|string|max:100',
            'departemen_id' => 'required|exists:departemens,id',
            'no_hp' => 'nullable|string|max:30',
            'alamat' => 'nullable|string',
            'status_karyawan' => 'required|in:Aktif,Nonaktif'
        ]);

        $karyawan->update([
            'nama_karyawan' => $request->nama_karyawan,
            'nik' => $request->nik,
            'jabatan' => $request->jabatan,
            'departemen_id' => $request->departemen_id,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'status_karyawan' => $request->status_karyawan,
        ]);

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan berhasil diupdate!');
    }

    public function destroy($id)
    {
        $karyawan = Karyawan::findOrFail($id);
        $karyawan->delete();

        return redirect()->route('karyawan.index')
            ->with('success', 'Karyawan berhasil dihapus!');
    }
}