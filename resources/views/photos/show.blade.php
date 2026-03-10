<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $photo->judul }} - Keysa Coffee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --espresso: #3d2b1f;
            --latte: #c0a080;
            --cream: #fdfaf5;
            --mocha: #6f4e37;
            --warm-white: #faf9f6;
        }

        body { 
            background-color: var(--warm-white); 
            color: var(--espresso); 
            font-family: 'Poppins', sans-serif;
        }

        h1, h6 { font-family: 'Playfair Display', serif; }

        .btn-back {
            color: var(--mocha);
            transition: 0.3s;
            font-size: 0.9rem;
        }
        .btn-back:hover { color: var(--espresso); letter-spacing: 1px; }

        .product-img {
            width: 100%;
            border-radius: 20px;
            object-fit: cover;
            background-color: var(--cream);
            max-height: 550px;
            box-shadow: 0 15px 35px rgba(61, 43, 31, 0.1);
            border: 5px solid white;
        }

        .comment-card {
            background-color: white;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 12px;
            border-left: 3px solid var(--latte);
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }

        .comment-section {
            height: 400px; 
            overflow-y: auto; 
            padding-right: 10px;
        }

        /* Scrollbar Styling */
        .comment-section::-webkit-scrollbar { width: 5px; }
        .comment-section::-webkit-scrollbar-track { background: var(--cream); }
        .comment-section::-webkit-scrollbar-thumb { background: var(--latte); border-radius: 10px; }

        .form-control {
            border-radius: 10px;
            border: 1px solid #e0dcd9;
            background-color: white;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: var(--latte);
        }

        .btn-coffee {
            background-color: var(--espresso);
            color: white;
            border-radius: 10px;
            padding: 10px 25px;
        }

        .btn-coffee:hover {
            background-color: var(--mocha);
            color: white;
        }

        .badge-author {
            background-color: var(--latte);
            color: white;
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 20px;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <a href="{{ route('photos.index') }}" class="text-decoration-none btn-back mb-4 d-inline-block fw-bold">
        ← Kembali ke Katalog
    </a>

    <div class="row g-5">
        <div class="col-md-7">
            <img src="{{ asset('storage/' . $photo->image_path) }}" class="product-img mb-3" alt="{{ $photo->judul }}">
            <div class="d-flex align-items-center gap-2 mt-2">
                <span class="badge-author">Owner: {{ $photo->user->name }}</span>
                <span class="text-muted small">• Diunggah pada {{ $photo->created_at->format('d M Y') }}</span>
            </div>
        </div>

        <div class="col-md-5">
            <div class="product-info mb-4">
                <h1 class="display-5 fw-bold mb-3" style="color: var(--espresso);">{{ $photo->judul }}</h1>
                <h6 class="text-uppercase fw-bold small text-muted mb-2" style="letter-spacing: 2px;">Deskripsi Rasa</h6>
                <p class="text-secondary" style="line-height: 1.8; font-size: 0.95rem;">
                    {{ $photo->deskripsi }}
                </p>
            </div>

            <hr style="border-top: 2px dashed var(--latte); opacity: 0.5;">

            <div class="mt-4">
                <h6 class="fw-bold mb-3 d-flex align-items-center">
                    Diskusi Pelanggan 
                    <span class="badge ms-2" style="background-color: var(--mocha); font-size: 0.7rem;">{{ $photo->comments->count() }}</span>
                </h6>
                
                <div class="comment-section">
                    @forelse($photo->comments as $comment)
                        <div class="comment-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="w-100">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="fw-bold small" style="color: var(--mocha);">{{ $comment->user->name }}</span>
                                        <span class="text-muted" style="font-size: 0.65rem;">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                    <p class="mb-0 mt-1 small text-secondary">{{ $comment->content }}</p>
                                </div>
                            </div>
                            @if(auth()->user()->role == 'admin' || auth()->id() == $comment->user_id)
                                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="mt-2 text-end">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm text-danger p-0 fw-bold" style="font-size: 0.65rem;" onclick="return confirm('Hapus komentar ini?')">Hapus</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <img src="https://raw.githubusercontent.com/Tarikul-Islam-Anik/Animated-Fluent-Emojis/master/Emojis/Food%20and%20Drink/Cookie.png" width="50" class="mb-2 opacity-50" />
                            <p class="text-muted small italic">Belum ada ulasan. Jadilah yang pertama memberikan kesan!</p>
                        </div>
                    @endforelse
                </div>

                <form action="{{ route('comments.store') }}" method="POST" class="mt-4 bg-white p-3 rounded-4 shadow-sm">
                    @csrf
                    <input type="hidden" name="photo_id" value="{{ $photo->id }}">
                    <div class="mb-2">
                        <textarea name="content" class="form-control" rows="2" placeholder="Bagikan kesan Anda tentang menu ini..." required></textarea>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-coffee btn-sm fw-bold">Kirim Ulasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="mt-5 py-5 text-center">
    <div class="container">
        <div class="mb-3">
            <span style="color: var(--latte); font-size: 1.5rem;">☕</span>
        </div>
        <h5 class="fw-bold mb-2" style="color: var(--espresso);">KEYSA</h5>
        <p class="text-muted small mb-0">&copy; 2026 Keysa Coffee & Bakery. Semua rasa memiliki cerita.</p>
    </div>
</footer>

</body>
</html>