<?php
namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Galery;
use App\Models\Post;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->limit(6)->get();

        $agendas = Post::whereHas('kategori', function($q) {
            $q->where('nama', 'Agenda');
        })->latest()->limit(3)->get();

        $galeries = Galery::with('fotos')->latest()->limit(6)->get();

        $fotos = Foto::latest()->limit(12)->get();

        return view('beranda', compact('posts', 'agendas', 'galeries', 'fotos'));
    }

    public function dashboard()
    {
        $totalPosts = Post::count();
        $totalGaleries = Galery::count();
        $totalFotos = Foto::count();

        $recentPosts = Post::latest()->limit(5)->get();
        $recentGaleries = Galery::latest()->limit(5)->get();
        $recentFotos = Foto::latest()->limit(5)->get();

        $chartData = Post::latest()->limit(10)->get();

        return view('dashboard', compact(
            'totalPosts',
            'totalGaleries',
            'totalFotos',
            'recentPosts',
            'recentGaleries',
            'recentFotos',
            'chartData'
        ));
    }
}
