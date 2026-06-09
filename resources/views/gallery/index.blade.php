@extends('layouts.app')

@section('title', 'Galeri Vintage')

@section('content')
<div class="container" style="max-width: 1100px;">
    <h2>Galeri Senyuman Klasik</h2>
    <p style="font-size: 18px; color: #6d5238; margin-bottom: 35px;">Koleksi foto nostalgia yang diabadikan oleh para pengunjung studio kami.</p>

    @if($photos->isEmpty())
        <div style="padding: 60px 20px; text-align: center; color: #8a7155; font-style: italic;">
            <i class="fa-solid fa-folder-open" style="font-size: 50px; opacity: 0.6; display: block; margin-bottom: 15px;"></i>
            Belum ada foto yang digantung di galeri ini. Jadilah yang pertama berfoto!
            <a href="{{ route('booth') }}" class="start-btn" style="display: block; width: fit-content; margin: 25px auto 0;"><i class="fa-solid fa-camera"></i> Ambil Foto Pertama</a>
        </div>
    @else
        <div class="gallery-grid">
            @foreach($photos as $photo)
                <div class="polaroid-wrapper">
                    <!-- Polaroid Card -->
                    <div class="polaroid-card">
                        <div class="polaroid-img-container">
                            <img src="{{ asset($photo->filepath) }}" alt="{{ $photo->title }}">
                        </div>
                        <div class="polaroid-caption">
                            <h4>{{ $photo->title ?: 'Kenangan Tanpa Judul' }}</h4>
                            <p class="author"><i class="fa-solid fa-user"></i> {{ $photo->user ? $photo->user->name : 'Pengunjung Anonim' }}</p>
                            <p class="meta">{{ $photo->created_at->diffForHumans() }} | Filter: {{ strtoupper($photo->filter_type) }}</p>
                            
                            <!-- Actions (Like & Delete) -->
                            <div class="polaroid-actions">
                                <button class="like-btn" data-id="{{ $photo->id }}">
                                    <i class="fa-solid fa-heart heart-icon" style="transition: transform 0.2s;"></i> <span class="like-count">{{ $photo->likes }}</span> Suka
                                </button>
                                
                                @auth
                                    @if(Auth::user()->isAdmin() || Auth::id() === $photo->user_id)
                                        <form action="{{ route('gallery.destroy', $photo->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus cetakan foto ini?');" style="display:inline; margin:0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="delete-btn" title="Hapus Foto"><i class="fa-solid fa-trash"></i></button>
                                        </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div style="margin-top: 40px; display: flex; justify-content: center; font-family: 'Special Elite', cursive;">
            {{ $photos->links() }}
        </div>
    @endif
</div>

<style>
    /* Grid & Polaroid Styles */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 40px 30px;
        padding-top: 10px;
    }
    
    .polaroid-wrapper {
        perspective: 1000px;
    }
    
    .polaroid-card {
        background: white;
        padding: 15px 15px 25px 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        border: 1px solid #eae2d5;
        border-radius: 4px;
        transition: 0.4s ease-out;
        display: flex;
        flex-direction: column;
        height: 100%;
        transform: rotate(var(--rotation, 0deg));
    }
    
    /* Tilting effect for real polaroid hang aesthetic */
    .polaroid-wrapper:nth-child(even) .polaroid-card {
        --rotation: -1.5deg;
    }
    .polaroid-wrapper:nth-child(odd) .polaroid-card {
        --rotation: 1.8deg;
    }
    .polaroid-wrapper:nth-child(3n) .polaroid-card {
        --rotation: -0.7deg;
    }
    .polaroid-wrapper:nth-child(4n) .polaroid-card {
        --rotation: 1.2deg;
    }

    .polaroid-card:hover {
        transform: rotate(0deg) scale(1.04);
        box-shadow: 0 12px 30px rgba(0,0,0,0.22);
        z-index: 5;
    }

    .polaroid-img-container {
        width: 100%;
        position: relative;
        overflow: hidden;
        border: 1px solid #f2ede4;
        background: #fdfcf7;
    }

    .polaroid-card img {
        width: 100%;
        height: auto;
        object-fit: cover;
        margin: 0;
        border: none;
        border-radius: 0;
        box-shadow: none;
        transition: 0.5s;
    }

    .polaroid-caption {
        margin-top: 15px;
        text-align: left;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .polaroid-caption h4 {
        font-family: 'Special Elite', cursive;
        color: #5a4634;
        font-size: 18px;
        margin-bottom: 5px;
        line-height: 1.3;
        word-break: break-word;
    }

    .polaroid-caption .author {
        font-family: 'Cormorant Garamond', serif;
        font-size: 16px;
        font-weight: bold;
        color: #8b6b4a;
        margin-bottom: 3px;
    }

    .polaroid-caption .meta {
        font-family: 'Cormorant Garamond', serif;
        font-size: 14px;
        color: #8a7155;
        font-style: italic;
        margin-bottom: 12px;
        flex-grow: 1;
    }

    .polaroid-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
    }

    .like-btn {
        background: #fff8ef;
        border: 1px solid #d8c3a5;
        color: #5a4634;
        padding: 5px 12px;
        border-radius: 8px;
        font-family: 'Special Elite', cursive;
        font-size: 13px;
        cursor: pointer;
        transition: 0.3s;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .like-btn:hover {
        background: #fcedd9;
        color: #a34e36;
        border-color: #a34e36;
    }
    
    .like-btn.liked {
        background: #fdf3f2;
        color: #a34e36;
        border-color: #a34e36;
        cursor: default;
    }

    .delete-btn {
        background: none;
        border: none;
        color: #a34e36;
        cursor: pointer;
        padding: 5px;
        font-size: 16px;
        transition: 0.3s;
        opacity: 0.7;
    }

    .delete-btn:hover {
        opacity: 1;
        transform: scale(1.2);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const likeButtons = document.querySelectorAll('.like-btn');
    
    likeButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const photoId = this.getAttribute('data-id');
            const heartIcon = this.querySelector('.heart-icon');
            const countSpan = this.querySelector('.like-count');
            
            if (this.classList.contains('liked')) {
                return;
            }

            fetch(`/gallery/${photoId}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    countSpan.textContent = data.likes;
                    this.classList.add('liked');
                    heartIcon.style.transform = 'scale(1.4)';
                    setTimeout(() => {
                        heartIcon.style.transform = 'scale(1)';
                    }, 250);
                }
            })
            .catch(err => console.error("Error liking photo:", err));
        });
    });
});
</script>
@endsection
