<?php
// ============================================
// FOTO CONTROLLER (SUDAH LENGKAP)
// ============================================
namespace App\Http\Controllers;

use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{
    /**
     * Display a listing of photos (PUBLIC)
     */
    public function index()
    {
        $fotos = Foto::latest()->paginate(20);
        return view('foto.index', compact('fotos'));
    }

    /**
     * Show the form for creating a new photo (ADMIN)
     */
    public function create()
    {
        // Jika Foto punya relasi dengan Galery, load galeries untuk dropdown
        $galeries = \App\Models\Galery::all();
        return view('foto.create', compact('galeries'));
    }

    /**
     * Store a newly created photo in database (ADMIN)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'galery_id' => 'nullable|exists:galeries,id', // Jika punya relasi dengan galery
        ]);

        // Handle upload image (wajib untuk foto)
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('fotos', 'public');
        }

        Foto::create($validated);

        return redirect()->route('foto.index')->with('success', 'Foto berhasil diupload!');
    }

    /**
     * Display the specified photo (PUBLIC)
     */
    public function show(Foto $foto)
    {
        return view('foto.show', compact('foto'));
    }

    /**
     * Show the form for editing the specified photo (ADMIN)
     */
    public function edit(Foto $foto)
    {
        $galeries = \App\Models\Galery::all();
        return view('foto.edit', compact('foto', 'galeries'));
    }

    /**
     * Update the specified photo in database (ADMIN)
     */
    public function update(Request $request, Foto $foto)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'galery_id' => 'nullable|exists:galeries,id',
        ]);

        // Handle upload image
        if ($request->hasFile('image')) {
            // Hapus image lama
            if ($foto->image) {
                Storage::disk('public')->delete($foto->image);
            }
            $validated['image'] = $request->file('image')->store('fotos', 'public');
        }

        $foto->update($validated);

        return redirect()->route('foto.index')->with('success', 'Foto berhasil diupdate!');
    }

    /**
     * Delete the specified photo from database (ADMIN)
     */
    public function destroy(Foto $foto)
    {
        // Hapus image jika ada
        if ($foto->image) {
            Storage::disk('public')->delete($foto->image);
        }

        $foto->delete();

        return redirect()->route('foto.index')->with('success', 'Foto berhasil dihapus!');
    }
}
