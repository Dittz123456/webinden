<?php
namespace App\Http\Controllers;

use App\Models\Galery;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(10);
        return view('post.index', compact('posts'));
    }

    public function create()
    {
        return view('post.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'   => 'required|string|max:255',
            'isi'     => 'nullable|string',
            'gambar'  => 'nullable|image|mimes:jpeg,png,jpg,gif,jfif|max:5120',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('fotos', 'public');
        }

        Post::create($validated);
        return redirect()->route('post.index')->with('success', 'Post berhasil dibuat!');
    }

    public function show(Post $post)
    {
        $galery = Galery::where('kategori_id', $post->kategori_id)
                    ->whereHas('fotos')
                    ->with('fotos')
                    ->first();

        $allPhotos = $galery ? $galery->fotos : collect();
        $heroImage = $post->gambar ?? ($allPhotos->isNotEmpty() ? $allPhotos->first()->gambar : null);

        $relatedPosts = Post::where('kategori_id', $post->kategori_id)
                    ->where('id', '!=', $post->id)
                    ->latest()
                    ->take(3)
                    ->get();

        return view('post.show', compact('post', 'heroImage', 'allPhotos', 'relatedPosts'));
    }

    public function edit(Post $post)
    {
        return view('post.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'judul'   => 'required|string|max:255',
            'isi'     => 'nullable|string',
            'gambar'  => 'nullable|image|mimes:jpeg,png,jpg,gif,jfif|max:5120',
        ]);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama kalau ada
            if ($post->gambar) {
                Storage::disk('public')->delete($post->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('fotos', 'public');
        }

        $post->update($validated);
        return redirect()->route('post.index')->with('success', 'Post berhasil diupdate!');
    }

    public function destroy(Post $post)
    {
        if ($post->gambar) {
            Storage::disk('public')->delete($post->gambar);
        }
        $post->delete();
        return redirect()->route('post.index')->with('success', 'Post berhasil dihapus!');
    }
}
