<?php

namespace App\Http\Controllers;

use App\Models\Galery;
use App\Models\Kategori;
use Illuminate\Http\Request;

class GaleryController extends Controller
{
    public function index()
    {
        $galeris = Galery::with(['kategori', 'fotos'])->latest()->paginate(10);
        return view('galery.index', compact('galeris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('galery.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'status'      => 'required|in:published,draft',
            'kategori_id' => 'nullable|exists:kategoris,id',
        ]);

        Galery::create($request->only('judul', 'deskripsi', 'status', 'kategori_id'));

        return redirect()->route('galery.index')->with('success', 'Galeri berhasil ditambahkan!');
    }

    public function show(Galery $galery)
    {
        $galery->load(['fotos', 'kategori']);
        return view('galery.show', compact('galery'));
    }

    public function edit(Galery $galery)
    {
        $kategoris = Kategori::all();
        return view('galery.edit', compact('galery', 'kategoris'));
    }

    public function update(Request $request, Galery $galery)
    {
        $request->validate([
            'judul'       => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'status'      => 'required|in:published,draft',
            'kategori_id' => 'nullable|exists:kategoris,id',
        ]);

        $galery->update($request->only('judul', 'deskripsi', 'status', 'kategori_id'));

        return redirect()->route('galery.index')->with('success', 'Galeri berhasil diupdate!');
    }

    public function destroy(Galery $galery)
    {
        $galery->delete();
        return redirect()->route('galery.index')->with('success', 'Galeri berhasil dihapus!');
    }
}
