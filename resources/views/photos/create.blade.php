<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unggah Produk Baru - Keysa Coffee</title>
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

        .create-container { 
            max-width: 900px; 
            margin-top: 3rem; 
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(61, 43, 31, 0.05);
        }

        .form-label { color: var(--mocha); letter-spacing: 0.5px; }

        .form-control { 
            border-radius: 10px; 
            padding: 0.75rem; 
            border: 1px solid #e0dcd9; 
            background-color: var(--warm-white);
        }

        .form-control:focus { 
            box-shadow: 0 0 0 0.25 margin rgba(192, 160, 128, 0.25); 
            border-color: var(--latte); 
        }

        .upload-placeholder {
            border: 2px dashed var(--latte);
            border-radius: 15px;
            height: 350px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: var(--cream);
            color: var(--mocha);
            transition: 0.3s;
        }

        .upload-placeholder:hover {
            background-color: #f5efe6;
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
    </style>
</head>
<body>

<div class="container create-container mb-5">
    <div class="mb-5 text-center text-md-start">
        <h2 class="fw-bold display-6">TAMBAH KOLEKSI</h2>
        <p class="text-muted">Lengkapi detail kopi atau roti baru untuk dipajang di etalase Keysa Coffee.</p>
        <hr style="width: 50px; border: 2px solid var(--latte); opacity: 1;">
    </div>

    <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-5">
            <div class="col-md-5">
                <label class="form-label small fw-bold uppercase">PREVIEW GAMBAR</label>
                <div class="upload-placeholder mb-3">
                    <img src="https://raw.githubusercontent.com/Tarikul-Islam-Anik/Animated-Fluent-Emojis/master/Emojis/Food%20and%20Drink/Hot%20Beverage.png" width="80" class="mb-2" />
                    <span class="small fw-medium">Siap untuk diunggah</span>
                </div>
                <div class="alert alert-coffee small">
                    💡 <strong>Tips:</strong> Gunakan foto dengan pencahayaan alami agar tampilan roti dan kopi terlihat lebih lezat.
                </div>
            </div>

            <div class="col-md-7">
                <div class="mb-3">
                    <label class="form-label small fw-bold">NAMA PRODUK / MENU</label>
                    <input type="text" name="judul" class="form-control" placeholder="Misal: Iced Brown Sugar Latte" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">PILIH FILE FOTO</label>
                    <input type="file" name="image_path" class="form-control" required>
                    <div class="form-text" style="font-size: 0.75rem;">Format gambar: JPG, PNG, atau WEBP.</div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">DESKRIPSI MENU</label>
                    <textarea name="deskripsi" class="form-control" rows="5" placeholder="Jelaskan komposisi atau rasa unik dari produk ini..." required></textarea>
                </div>

                <div class="d-flex align-items-center gap-4">
                    <button type="submit" class="btn btn-coffee fw-bold">SIMPAN KE KATALOG</button>
                    <a href="{{ route('photos.index') }}" class="text-decoration-none text-muted small hover-bold">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>

<footer class="mt-5 py-5 text-center">
    <div class="container">
        <h5 class="fw-bold mb-2" style="color: var(--espresso);">KEYSA</h5>
        <p class="text-muted small mb-0">&copy; 2026 Keysa Coffee & Bakery - Menemani Hari Anda.</p>
    </div>
</footer>

</body>
</html>