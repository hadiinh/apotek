<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Apotek Zaid Farma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="login-shell">
        <div class="login-side">
            <div class="brand-mark" style="width:64px;height:64px;font-size:22px;background:#fff;color:var(--primary);margin-bottom:24px;">ZF</div>
            <h2>Apotek Zaid Farma</h2>
            <p>Sistem manajemen resep dokter berbasis web untuk kemudahan pelayanan pasien di apotek modern Indonesia. Cepat, profesional, dan terintegrasi.</p>
        </div>

        <div class="login-form-wrap">
            <div class="login-form-card">
                <h2 style="font-weight:700;margin-bottom:8px;">Selamat Datang</h2>
                <p style="color:var(--text-light);margin-bottom:28px;">Silakan masuk untuk mengakses panel admin.</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group" style="margin-bottom:16px;">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" required autofocus
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="admin@apotek.test">
                        @error('email')<div class="invalid-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group" style="margin-bottom:16px;">
                        <label for="password">Kata Sandi</label>
                        <input id="password" name="password" type="password" required
                               class="form-control" placeholder="••••••••">
                    </div>

                    <div class="form-group" style="margin-bottom:24px;">
                        <label style="display:flex;align-items:center;gap:8px;font-weight:500;">
                            <input type="checkbox" name="remember"> Ingat saya
                        </label>
                    </div>

                    <button type="submit" class="btn-primary-clean" style="width:100%;justify-content:center;">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
