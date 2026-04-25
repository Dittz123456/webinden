<!DOCTYPE html>
<html lang="id">
@include('components._head')
<body class="font-[Poppins] bg-[#F9F9FC]">

    @include('components._navbar')

    <main style="max-width: 800px; margin: 48px auto; padding: 0 24px;">

        <a href="{{ route('post.index') }}" style="font-size: 13px; color: #A3A6AE; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; margin-bottom: 24px;">
            ← Kembali ke daftar post
        </a>

        <div style="background: white; border: 1px solid #EEF0F7; border-radius: 20px; padding: 32px;">
            <h1 class="font-bold" style="font-size: 22px; color: #1A1D26; margin-bottom: 24px;">Edit Post</h1>

            @if($errors->any())
                <div style="background: #FEE2E2; color: #991B1B; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 14px;">
                    <ul style="margin: 0; padding-left: 16px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('post.update', $post) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #1A1D26; margin-bottom: 8px;">Judul</label>
                    <input type="text" name="judul" value="{{ old('judul', $post->judul) }}"
                        style="width: 100%; padding: 12px 16px; border: 1px solid #EEF0F7; border-radius: 12px; font-size: 14px; outline: none; font-family: Poppins;" />
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #1A1D26; margin-bottom: 8px;">Isi Konten</label>
                    <textarea name="isi" rows="6"
                        style="width: 100%; padding: 12px 16px; border: 1px solid #EEF0F7; border-radius: 12px; font-size: 14px; outline: none; font-family: Poppins; resize: vertical;">{{ old('isi', $post->isi) }}</textarea>
                </div>

                <div style="margin-bottom: 28px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; color: #1A1D26; margin-bottom: 8px;">Gambar</label>

                    @if($post->gambar)
                        <div style="margin-bottom: 12px;">
                            <img src="{{ asset('storage/' . $post->gambar) }}"
                                 style="width: 100%; max-height: 200px; object-fit: cover; border-radius: 12px;" />
                            <p style="font-size: 11px; color: #A3A6AE; margin-top: 6px;">Gambar saat ini. Upload baru untuk mengganti.</p>
                        </div>
                    @endif

                    <input type="file" name="gambar" accept="image/*"
                        style="width: 100%; padding: 12px 16px; border: 1px solid #EEF0F7; border-radius: 12px; font-size: 14px; font-family: Poppins;" />
                    <p style="font-size: 11px; color: #A3A6AE; margin-top: 6px;">Format: JPG, PNG, GIF. Maksimal 5MB.</p>
                </div>

                <button type="submit"
                    style="background: #B91C1C; color: white; font-weight: 600; padding: 13px 28px; border-radius: 12px; border: none; cursor: pointer; font-size: 14px; font-family: Poppins;">
                    Update Post
