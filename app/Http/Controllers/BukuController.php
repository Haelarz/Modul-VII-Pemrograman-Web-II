<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index() {
        $bukus = Buku::all();
        return view('buku.index', compact('bukus'));
    }

    public function create() {
        return view('buku.create');
    }

    public function store(Request $request) {
        $messages = [
            'required' => 'Kolom :attribute harus diisi.',
            'string' => 'Kolom :attribute harus berupa teks/string.',
            'numeric' => 'Kolom :attribute harus berupa angka.',
            'gt' => 'Tahun terbit harus lebih besar dari 1800.',
            'lt' => 'Tahun terbit harus lebih kecil dari 2024.'
        ];

        $request->validate([
            'judul' => 'required|string',
            'penulis' => 'required|string',
            'penerbit' => 'required|string',
            'tahun_terbit' => 'required|numeric|gt:1800|lt:2024',
        ], $messages);

        Buku::create($request->all());
        return redirect()->route('buku.index')->with('success', 'Data buku berhasil ditambahkan!');
    }

    public function edit($id) {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id) {
        $messages = [
            'required' => 'Kolom :attribute harus diisi.',
            'string' => 'Kolom :attribute harus berupa teks/string.',
            'numeric' => 'Kolom :attribute harus berupa angka.',
            'gt' => 'Tahun terbit harus lebih besar dari 1800.',
            'lt' => 'Tahun terbit harus lebih kecil dari 2024.'
        ];

        $request->validate([
            'judul' => 'required|string',
            'penulis' => 'required|string',
            'penerbit' => 'required|string',
            'tahun_terbit' => 'required|numeric|gt:1800|lt:2024',
        ], $messages);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all());
        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy($id) {
        $buku = Buku::findOrFail($id);
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus!');
    }
}