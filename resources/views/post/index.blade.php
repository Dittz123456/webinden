<!DOCTYPE html>
<html lang="id">
@include('components._head')
<body class="font-[Poppins] bg-[#F9F9FC]">

    @include('components._navbar')

    <main style="max-width: 1280px; margin: 48px auto; padding: 0 24px;">
        <h1 class="font-bold" style="font-size: 24px; color: #1A1D26; margin-bottom: 24px;">Semua Post</h1>

        @if(session('success'))
            <div style="background: #DCFCE7; color: #166534; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 14px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="display: flex; flex-direction: column; gap: 16px;">
            @forelse($posts as $post)
                <div style="background: white; border: 1px solid #EEF0F7; border-radius: 16px; padding: 20px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <h2 class="font-semibold" style="font-size: 16px; color: #1A1D26;">{{ $post->judul }}</h2>
                        <p style="font-size: 13px; color: #A3A6AE; margin-top: 4px;">{{ $post->created_at->translatedFormat('d F Y') }}</p>
                    </div>
                    <div style="display: flex; gap: 8px;">
                        <a href="{{ route('post.show', $post) }}"
                           style="font-size: 13px; padding: 8px 14px; border-radius: 8px; background: #F1F5F9; color: #1A1D26; text-decoration: none;">
                           Lihat
                        </a>
                        <a href="{{ route('post.edit', $post) }}"
                           style="font-size: 13px; padding: 8px 14px; border-radius: 8px; background: #FEF9C3; color: #854D0E; text-decoration: none;">
                           Edit
                        </a>
                        <form action="{{ route('post.destroy', $post) }}" method="POST" onsubmit="return confirm('Hapus post ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                style="font-size: 13px; padding: 8px 14px; border-radius: 8px; background: #FEE2E2; color: #991B1B; border: none; cursor: pointer;">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p style="color: #A3A6AE; font-size: 14px;">Belum ada post.</p>
            @endforelse
        </div>

        <div style="margin-top: 24px;">
            {{ $posts->links() }}
        </div>
    </main>

    @include('components._footer')
    @include('components._scripts')

</body>
</html>
