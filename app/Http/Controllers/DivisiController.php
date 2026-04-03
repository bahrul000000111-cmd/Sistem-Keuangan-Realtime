<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use Illuminate\Http\Request;

class DivisiController extends Controller
{
    // Tampilin semua data divisi
  public function index()
    {
        // Ambil semua divisi, lalu urutkan agar Tata Pemerintahan jadi pertama
        $divisis = Divisi::orderByRaw("CASE nama_divisi WHEN 'Tata Pemerintahan' THEN 1 ELSE 2 END, nama_divisi ASC")->get();
        return view('divisi.index', compact('divisis'));
    }

    // Tampilin form buat tambah divisi
    public function create()
    {
        return view('divisi.create');
    }

    // Simpen data divisi baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_divisi' => 'required|string|max:100|unique:divisis',
            'deskripsi' => 'nullable|string'
        ]);

        Divisi::create($request->all());

        return redirect()->route('divisi.index')->with('success', 'Divisi berhasil ditambahkan!');
    }

    // Tampilin detail divisi
    public function show(Divisi $divisi)
    {
        return view('divisi.show', compact('divisi'));
    }

    // Tampilin form edit divisi
    public function edit(Divisi $divisi)
    {
        return view('divisi.edit', compact('divisi'));
    }

    // Update data divisi
    public function update(Request $request, Divisi $divisi)
    {
        $request->validate([
            'nama_divisi' => 'required|string|max:100|unique:divisis,nama_divisi,'.$divisi->id,
            'deskripsi' => 'nullable|string'
        ]);

        $divisi->update($request->all());

        return redirect()->route('divisi.index')->with('success', 'Divisi berhasil diupdate!');
    }

    // Hapus data divisi
    public function destroy(Divisi $divisi)
    {
        $divisi->delete();
        return redirect()->route('divisi.index')->with('success', 'Divisi berhasil dihapus!');
    }
}