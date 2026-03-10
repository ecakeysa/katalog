<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keysa Coffee & Bakery - Katalog</title>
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

        h2, .navbar-brand {
            font-family: 'Playfair Display', serif;
        }

        /* Navbar Style */
        .navbar { 
            background-color: var(--espresso) !important;
            border-bottom: 3px solid var(--latte);
        }
        .navbar-brand, .nav-link { 
            color: var(--cream) !important; 
        }

        /* Card Style */
        .product-card {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 15px;
            box-shadow: 0 4px 15px rgba(61, 43, 31, 0.1);
            transition: all 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(61, 43, 31, 0.15);
        }

        .img-wrapper {
            overflow: hidden;
            border-radius: 12px;
            background-color: var(--cream);
            border: 1px solid #eee;
        }

        .img-wrapper img {
            transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            height: 250px; 
            width: 100%; 
            object-fit: cover;
        }

        .product-card:hover img {
            transform: scale(1.1);
        }

        /* Buttons */
        .btn-coffee {
            background-color: var(--mocha);
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-coffee:hover {
            background-color: var(--espresso);
            color: var(--latte);
        }

        .btn-outline-coffee {
            border: 2px solid var(--latte);
            color: var(--mocha);
            border-radius: 25px;
            font-weight: 600;
        }

        .btn-outline-coffee:hover {
            background-color: var(--latte);
            color: white;
        }

        /* Badge Admin */
        .badge-role {
            background-color: var(--latte);
            color: var(--espresso);
            font-size: 0.65rem;
            padding: 3px 10px;
            border-radius: 10px;
        }

        footer {
            background-color: var(--espresso);
            color: var(--cream);
            margin-top: 80px;
        }

        .section-title {
            position: relative;
            display: inline-block;
            padding-bottom: 10px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 50%;
            height: 3px;
            background: var(--latte);
            bottom: 0;
            left: 0;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg py-3 sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="#">KEYSA <span style="color: var(--latte);">COFFEE</span></a>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end d-none d-sm-block text-white">
                <p class="mb-0 small fw-bold">{{ auth()->user()->name }}</p>
                <span class="badge-role">{{ strtoupper(auth()->user()->role) }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm px-4 rounded-pill">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h2 class="fw-bold display-5 section-title">Menu Spesial Kami</h2>
            <p class="text-muted mt-2">Temukan kehangatan kopi pilihan dan kelembutan roti panggang kami setiap hari.</p>
        </div>
        <div class="col-md-6 text-md-end">
            @if(auth()->user()->role == 'admin')
                <a href="{{ route('photos.create') }}" class="btn btn-coffee px-4 py-2 shadow">+ Tambah Koleksi</a>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 py-3 text-center mb-4 shadow-sm" style="background-color: #d4edda; color: #155724;">
            ✨ {{ session('success') }}
        </div>
    @endif

    <div class="row g-4">
        @foreach($photos as $photo)
            <div class="col-6 col-lg-3">
                <div class="product-card">
                    <a href="{{ route('photos.show', $photo->id) }}" class="text-decoration-none">
                        <div class="img-wrapper mb-3">
                            <img src="{{ asset('storage/' . $photo->image_path) }}" alt="{{ $photo->judul }}">
                        </div>
                        <h6 class="text-dark fw-bold mb-2 text-truncate" style="color: var(--espresso) !important;">{{ $photo->judul }}</h6>
                    </a>
                    
                    <div class="d-grid gap-2 mt-3">
                        <a href="{{ route('photos.show', $photo->id) }}" class="btn btn-coffee btn-sm">Detail Produk</a>
                        
                        @if(auth()->user()->role == 'admin')
                        <div class="d-flex gap-1">
                            <a href="{{ route('photos.edit', $photo->id) }}" class="btn btn-outline-coffee btn-sm flex-grow-1">Edit</a>
                            <form action="{{ route('photos.destroy', $photo->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm px-3">Hapus</button>
                            </form>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<footer class="py-5">
    <div class="container text-center">
        <h4 class="fw-bold mb-3">KEYSA</h4>
        <p class="mb-0 opacity-75 small">Dibuat dengan ❤️ untuk pecinta Kopi & Roti</p>
        <p class="mt-2 small opacity-50">&copy; 2026 Keysa Coffee & Bakery. All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>