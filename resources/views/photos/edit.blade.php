<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit {{ $photo->judul }} - Keysa Coffee</title>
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

        h2 { font-family: 'Playfair Display', serif; color: var(--espresso); }

        .edit-container { 
            max-width: 900px; 
            margin-top: 3rem; 
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(61, 43, 31, 0.05);
        }

        .img-preview { 
            width: 100%; 
            border-radius: 15px; 
            object-fit: cover; 
            height: 350px; 
            background-color: var(--cream);
            border: 2px solid var(--latte);
        }

        .form-label { color: var(--mocha); letter-spacing: 0.5px; }

        .form-control { 
            border-radius: 10px; 
            padding: 0.75rem; 
            border: 1px solid #e0dcd9; 
            background-color: var(--warm-white);
        }

        .form-control:focus { 
            box-shadow: 0 0 0 0.25rem rgba(192, 160, 128, 0.25); 
            border-color: var(--latte); 
        }

        /* Tombol Kopi */
        .btn-coffee {
            background-color: var(--espresso);
            color: var(--cream);
            border: none;
            border-radius: 50px;
            padding: 12px 35px;
            transition: 0.3s;
        }

        .btn-coffee:hover {
            background-color: var(--mocha);
            color: white;
            transform: translateY(-2px);
        }

        .alert-coffee {
            background-color: var(--cream);
            border-left: 4px solid var(--latte);
            color: var(--mocha);
        }

        .hover-bold:hover {
            font-weight: 600;
            color: var(--espresso) !important;
        }
    </style>
</head>
<body>

<div class="container edit-container mb-5">
    <div class="mb-5 text-center text-md-start">
        <h2 class="fw-bold display-6">PERBARUI MENU</h2>
        <p class="text-muted">Sesuaikan informasi produk untuk menjaga kualitas katalog Keysa Coffee.</p>
        <hr style="width: 50px; border: 2px solid var(--latte); opacity: 1;">
    </div>

    <form action="{{ route('photos.update', $photo->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-5">
            <div class="col-md-5">
                <label class="form-label small fw-bold mb-3">TAMPILAN SAAT INI</label>
                <img src="{{ asset('storage/' . $photo->image_path) }}" class="img-preview shadow-sm mb-3" alt="{{ $photo->judul }}">
                
                <div class="alert alert-coffee small d-flex align-items-center gap-2">
                    <img src="https://raw.githubusercontent.com/Tarikul-Islam-Anik/Animated-Fluent-Emojis/master/Emojis/Objects/Light%20Bulb.png" width="25" /> 
                    <span>Gunakan foto sudut pandang <em>close-up</em> agar detail tekstur roti atau buih kopi terlihat jelas.</span>
                </div>
            </div>

            <div class="col-md-7">
                <div class="mb-3">
                    <label class="form-label small fw-bold">NAMA PRODUK</label>
                    <input type="text" name="judul" class="form-control" value="{{ $photo->judul }}" required placeholder="Masukkan judul produk">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">GANTI FOTO (OPSIONAL)</label>
                    <input type="file" name="image_path" class="form-control">
                    <div class="form-text text-muted" style="font-size: 0.75rem;">Biarkan kosong jika tetap ingin menggunakan foto lama.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">DESKRIPSI PRODUK</label>
                    <textarea name="deskripsi" class="form-control" rows="5" required placeholder="Jelaskan detail produk kamu...">{{ $photo->deskripsi }}</textarea>
                </div>

                <div class="d-flex align-items-center gap-4">
                    <button type="submit" class="btn btn-coffee fw-bold shadow-sm">SIMPAN PERUBAHAN</button>
                    <a href="{{ route('photos.index') }}" class="text-decoration-none text-muted small hover-bold">Batal & Kembali</a>
                </div>
            </div>
        </div>
    </form>
</div>

<footer class="mt-5 py-5 text-center">
    <div class="container">
        <h5 class="fw-bold mb-2" style="color: var(--espresso);">KEYSA</h5>
        <p class="text-muted small mb-0">&copy; 2026 Keysa Coffee & Bakery - Rasa Klasik, Sentuhan Modern.</p>
    </div>
</footer>

</body>
</html>