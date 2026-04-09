<?php

namespace App\Http\Controllers;

use App\Models\Galery;
use App\Models\Kategori;
use App\Models\Post;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil galeri dengan relasi kategori dan fotos
        $galeries = Galery::with(['kategori', 'fotos'])
            ->published()
            ->latest('id')
            ->take(5)
            ->get();

        // Ambil galeri berdasarkan kategori 'Peta Sekolah'
        $petaSekolah = Galery::whereHas('kategori', function ($query) {
            $query->where('nama', 'Peta Sekolah');
        })->with('fotos')->published()->first();

        // Ambil semua kategori
        $kategoris = Kategori::withCount('galeries')->get();

        // Ambil posts terbaru dengan relasi kategori
        $posts = Post::with(['kategori', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('beranda', compact('galeries', 'petaSekolah', 'kategoris', 'posts'));
    }
}
