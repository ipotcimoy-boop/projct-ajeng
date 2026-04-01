<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\Request;

class TambahAnggotaController extends Controller
{
    // ✅ INDEX
    public function index()
    {
        $anggota = Anggota::with('user')->get();
        return view('tambah_anggota.index', compact('anggota'));
    }

    // ✅ CREATE
    public function create()
    {
        $users = User::where('level', 'anggota')->get();
        return view('tambah_anggota.create', compact('users'));
    }

    // ✅ STORE
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'nis' => 'required',
            'kelas' => 'required',
            'alamat' => 'nullable'
        ]);

        Anggota::create($request->all());

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil ditambahkan');
    }

    // ✅ DETAIL / VIEW
    public function show($id)
    {
        $anggota = Anggota::with('user')->findOrFail($id);
        return view('tambah_anggota.view', compact('anggota'));
    }

    // ✅ EDIT
    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        $users = User::where('level', 'anggota')->get();

        return view('tambah_anggota.edit', compact('anggota', 'users'));
    }

    // ✅ UPDATE
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'user_id' => 'required',
            'nis' => 'required',
            'kelas' => 'required',
            'alamat' => 'nullable'
        ]);

        $anggota->update($request->all());

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil diupdate');
    }

    // ✅ DELETE
    public function destroy($id)
    {
        Anggota::destroy($id);

        return redirect()->route('anggota.index')
            ->with('success', 'Data anggota berhasil dihapus');
    }
}