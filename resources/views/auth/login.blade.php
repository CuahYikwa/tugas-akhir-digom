<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Administrator — GKII Daerah Baliem Tengah</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        :root {
            --navy-primary: #0F294A;
            --navy-dark: #09192F;
            --gold-accent: #D4AF37;
            --gold-hover: #B89426;
            --bg-light: #F4F6F9;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, var(--navy-dark) 0%, var(--navy-primary) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .login-card {
            background: #FFFFFF;
            border-radius: 16px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
            overflow: hidden;
            max-width: 440px;
            width: 100%;
            border-top: 5px solid var(--gold-accent);
        }

        .login-header {
            background-color: var(--bg-light);
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid #E5E9F0;
        }

        .brand-badge {
            width: 64px;
            height: 64px;
            background: var(--navy-primary);
            color: var(--gold-accent);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
            margin-bottom: 1rem;
            box-shadow: 0 8px 20px rgba(15, 41, 74, 0.25);
        }

        .login-body {
            padding: 2rem;
        }

        .form-control {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 1px solid #D1D9E6;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: var(--navy-primary);
            box-shadow: 0 0 0 0.2rem rgba(15, 41, 74, 0.15);
        }

        .btn-navy {
            background-color: var(--navy-primary);
            color: #FFFFFF;
            font-weight: 600;
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            border: none;
            transition: all 0.25s ease;
        }

        .btn-navy:hover {
            background-color: var(--navy-dark);
            color: var(--gold-accent);
            transform: translateY(-1px);
        }

        .back-link {
            color: #64748B;
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--navy-primary);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="login-header">
            <div class="brand-badge">
                <i class="fas fa-church"></i>
            </div>
            <h5 class="fw-bold text-dark mb-1">Portal Administrator</h5>
            <p class="text-muted small mb-0">Sistem Informasi GKII Daerah Baliem Tengah</p>
        </div>

        <div class="login-body">
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show small rounded-3" role="alert">
                    <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small rounded-3">
                    <i class="fas fa-triangle-exclamation me-1"></i> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small text-secondary">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" id="email" class="form-control border-start-0"
                               value="{{ old('email') }}" placeholder="nama@gkiibaliemtengah.or.id" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small text-secondary">Kata Sandi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0"
                               placeholder="••••••••" required>
                        <button class="btn btn-outline-secondary border-start-0 bg-light text-muted" type="button" id="togglePassword">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-navy w-100 mb-3">
                    <i class="fas fa-right-to-bracket me-2"></i> Masuk ke Dashboard
                </button>

                <div class="text-center">
                    <a href="{{ route('home') }}" class="back-link">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda Publik
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>