<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Galery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{
    public function index()
    {
        $fotos = Foto::with('galeri')->latest()->paginate(12);
        return view('foto.index', compact('fotos'));
    }

    public function create()
    {
        $galeries = Galery::all();
        return view('foto.create', compact('galeries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'gambar'    => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'nullable|string',
            'galeri_id' => 'nullable|exists:galeries,id',
        ]);

        // Upload gambar
        $path = $request->file('gambar')->store('fotos', 'public');

        Foto::create([
            'judul'     => $request->judul,
            'gambar'    => $path,
            'deskripsi' => $request->deskripsi,
            'galeri_id' => $request->galeri_id,
        ]);

        return redirect()->route('foto.index')->with('success', 'Foto berhasil ditambahkan!');
    }

    public function show(Foto $foto)
    {
        return view('foto.show', compact('foto'));
    }

    public function edit(Foto $foto)
    {
        $galeries = Galery::all();
        return view('foto.edit', compact('foto', 'galeries'));
    }

    public function update(Request $request, Foto $foto)
    {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'deskripsi' => 'nullable|string',
            'galeri_id' => 'nullable|exists:galeries,id',
        ]);

        $data = $request->only('judul', 'deskripsi', 'galeri_id');

        // Jika ada gambar baru, hapus yang lama dan upload yang baru
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($foto->gambar);
            $data['gambar'] = $request->file('gambar')->store('fotos', 'public');
        }

        $foto->update($data);

        return redirect()->route('foto.index')->with('success', 'Foto berhasil diupdate!');
    }

    public function destroy(Foto $foto)
    {
        Storage::disk('public')->delete($foto->gambar);
        $foto->delete();
        return redirect()->route('foto.index')->with('success', 'Foto berhasil dihapus!');
    }
}
