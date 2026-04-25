<?php
// ============================================
// GALERY CONTROLLER (SUDAH LENGKAP)
// ============================================
namespace App\Http\Controllers;

use App\Models\Galery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleryController extends Controller
{
    /**
     * Display a listing of galleries (PUBLIC)
     */
    public function index()
    {
        $galeries = Galery::latest()->paginate(12);
        return view('galery.index', compact('galeries'));
    }

    /**
     * Show the form for creating a new gallery (ADMIN)
     */
    public function create()
    {
        return view('galery.create');
    }

    /**
     * Store a newly created gallery in database (ADMIN)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle upload image
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('galeries', 'public');
        }

        Galery::create($validated);

        return redirect()->route('galery.index')->with('success', 'Galery berhasil dibuat!');
    }

    /**
     * Display the specified gallery (PUBLIC)
     */
    public function show(Galery $galery)
    {
        $galery->load('fotos'); // Load relasi fotos jika ada
        return view('galery.show', compact('galery'));
    }

    /**
     * Show the form for editing the specified gallery (ADMIN)
     */
    public function edit(Galery $galery)
    {
        return view('galery.edit', compact('galery'));
    }

    /**
     * Update the specified gallery in database (ADMIN)
     */
    public function update(Request $request, Galery $galery)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle upload image
        if ($request->hasFile('image')) {
            // Hapus image lama
            if ($galery->image) {
                Storage::disk('public')->delete($galery->image);
            }
            $validated['image'] = $request->file('image')->store('galeries', 'public');
        }

        $galery->update($validated);

        return redirect()->route('galery.index')->with('success', 'Galery berhasil diupdate!');
    }

    /**
     * Delete the specified gallery from database (ADMIN)
     */
    public function destroy(Galery $galery)
    {
        // Hapus image jika ada
        if ($galery->image) {
            Storage::disk('public')->delete($galery->image);
        }

        $galery->delete();

        return redirect()->route('galery.index')->with('success', 'Galery berhasil dihapus!');
    }
}
