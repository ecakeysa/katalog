<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Keysa Coffee & Bakery</title>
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
            background: linear-gradient(135deg, #f1e9db 0%, var(--warm-white) 100%);
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            font-family: 'Poppins', sans-serif;
            color: var(--espresso);
        }

        .register-card { 
            width: 100%; 
            max-width: 420px; 
            padding: 2.5rem; 
            background: white;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(61, 43, 31, 0.1);
            border: 1px solid rgba(192, 160, 128, 0.2);
        }

        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 2.2rem;
            color: var(--espresso);
        }

        .form-control { 
            border-radius: 12px; 
            padding: 0.7rem 1.2rem; 
            border: 1px solid #e0dcd9; 
            background-color: var(--warm-white);
            font-size: 0.85rem;
        }

        .form-control:focus { 
            box-shadow: 0 0 0 0.25rem rgba(192, 160, 128, 0.15); 
            border-color: var(--latte); 
        }

        .btn-coffee { 
            background-color: var(--espresso);
            color: white;
            border-radius: 12px; 
            padding: 0.8rem; 
            font-weight: 600; 
            border: none;
            transition: 0.3s;
        }

        .btn-coffee:hover { 
            background-color: var(--mocha);
            color: white;
            transform: translateY(-2px);
        }

        .text-latte { color: var(--latte) !important; }
    </style>
</head>
<body>

<div class="register-card">
    <div class="text-center mb-4">
        <div class="brand-logo">GABUNG</div>
        <p class="text-muted small">Mulai petualangan rasa di Keysa Coffee</p>
    </div>

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">NAMA LENGKAP</label>
            <input type="text" name="name" class="form-control" placeholder="Nama Anda" required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">ALAMAT EMAIL</label>
            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label small fw-bold text-secondary">KATA SANDI</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold text-secondary">KONFIRMASI SANDI</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-coffee w-100 shadow-sm">BUAT AKUN</button>
    </form>

    <div class="text-center mt-4">
        <p class="text-muted small">
            Sudah bergabung sebelumnya? 
            <a href="{{ route('login') }}" class="fw-bold text-decoration-none text-latte border-bottom border-latte">Masuk Di Sini</a>
        </p>
    </div>
    
    <div class="text-center mt-3">
        <small class="text-muted" style="font-size: 0.65rem; opacity: 0.6;">&copy; 2026 KEYSA • Coffee & Bakery</small>
    </div>
</div>

</body>
</html>