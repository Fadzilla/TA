<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | F3 Family Farm</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
                :root {
            --yolk: #FFC20E;
            --yolk-dark: #0B7A55;
            --yolk-soft: #E3F3EC;
            --shell: #F4F6F5;
            --barn: #01331F;
            --barn-2: #0B7A55;
            --text: #14261D;
            --muted: #66766E;
            --border: #DEE6E2;
            --danger: #D2483C;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--shell);
            color: var(--text);
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.1fr 1fr;
            align-content: start;
        }
        /* Kedua panel selalu setinggi layar penuh (tidak menggantung) */
        .brand-panel, .form-panel { min-height: 100vh; }

        /* ===== Panel kiri (brand) ===== */
        .brand-panel {
            position: relative; overflow: hidden;
            background: var(--barn);
            color: #DDEFE6;
            padding: 48px 56px;
            display: flex; flex-direction: column; justify-content: space-between;
        }
        .brand-panel::before, .brand-panel::after {
            content: ""; position: absolute; border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
            background: rgba(244,166,42,.10);
        }
        .brand-panel::before { width: 380px; height: 470px; right: -110px; top: -90px; transform: rotate(18deg); }
        .brand-panel::after  { width: 260px; height: 320px; left: -80px; bottom: -100px; transform: rotate(-20deg); background: rgba(244,166,42,.07); }

        .brand { display: flex; align-items: center; gap: 14px; position: relative; z-index: 1; }
        .brand-logo { width: 56px; height: 48px; flex-shrink: 0; display: grid; place-items: center; }
        .brand-sep  { width: 1px; height: 46px; background: rgba(255,255,255,.22); }
        .brand-name { font-weight: 800; font-size: 28px; line-height: 1; color: #fff; }
        .brand-sub  { font-size: 11px; letter-spacing: .16em; color: rgba(255,255,255,.72); margin-top: 6px; white-space: nowrap; }

        .hero { position: relative; z-index: 1; max-width: 460px; }
        .hero h1 { font-size: 38px; line-height: 1.2; font-weight: 800; color: #fff; margin-bottom: 16px; }
        .hero h1 span { color: var(--yolk); }
        .hero p { font-size: 16px; line-height: 1.7; color: #DDEFE6; }

        .features { position: relative; z-index: 1; display: flex; gap: 24px; flex-wrap: wrap; }
        .feature { display: flex; align-items: center; gap: 10px; font-size: 14px; color: #DDEFE6; }
        .feature i {
            width: 34px; height: 34px; border-radius: 10px; display: grid; place-items: center;
            background: rgba(244,166,42,.15); color: var(--yolk); font-size: 16px;
        }

        /* ===== Panel kanan (form) ===== */
        .form-panel { display: grid; place-items: center; padding: 40px 24px; }
        .login-card { width: 100%; max-width: 400px; }
        .login-card h2 { font-size: 28px; font-weight: 800; margin-bottom: 6px; }
        .login-card .sub { color: var(--muted); font-size: 15px; margin-bottom: 30px; }

        .alert { display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; }
        .alert-danger  { background: #FBE4E1; color: var(--danger); border: 1px solid #F3C6C0; }
        .alert-success { background: #E9F3E3; color: #356A25; border: 1px solid #CFE3C3; }

        .field { margin-bottom: 14px; }
        .field label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 6px; }
        .input-icon { position: relative; }
        .input-icon > i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--muted); pointer-events: none; }
        .field input {
            width: 100%; height: 50px; padding: 0 46px 0 42px;
            font: inherit; font-size: 15px; color: var(--text);
            background: #fff; border: 1px solid var(--border); border-radius: 12px;
            transition: .15s;
        }
        .field input:focus { outline: none; border-color: var(--yolk); box-shadow: 0 0 0 4px rgba(244,166,42,.18); }
        .field input.is-invalid { border-color: var(--danger); }
        .error { font-size: 13px; color: var(--danger); margin-top: 5px; }

        .toggle-pw {
            position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            width: 34px; height: 34px; border: none; background: none; cursor: pointer;
            color: var(--muted); border-radius: 8px; font-size: 17px;
        }
        .toggle-pw:hover { background: var(--yolk-soft); color: var(--yolk-dark); }

        .btn-login {
            width: 100%; height: 50px; margin-top: 8px;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            background: var(--yolk); color: var(--barn);
            border: none; border-radius: 12px; cursor: pointer;
            font: inherit; font-size: 16px; font-weight: 700; transition: .15s;
        }
        .btn-login:hover { background: var(--yolk-dark); color: #fff; }

        .switch { margin-top: 22px; text-align: center; font-size: 14px; color: var(--muted); }
        .switch a { color: var(--yolk-dark); font-weight: 700; }
        .switch a:hover { text-decoration: underline; }

        .foot { margin-top: 28px; text-align: center; font-size: 13px; color: var(--muted); }

        @media (max-width: 900px) {
            body { grid-template-columns: 1fr; }
            .brand-panel { min-height: auto; }
            .brand-panel { padding: 28px 24px; gap: 24px; }
            .hero h1 { font-size: 26px; }
            .hero p, .features { display: none; }
        }
    </style>
</head>
<body>

    {{-- ===== Panel kiri ===== --}}
    <section class="brand-panel">
        <div class="brand">
            <div class="brand-logo">
                <svg viewBox="0 0 64 48" width="56" height="42" aria-hidden="true">
                    <path d="M9 7V41M9 7H27M9 24H22" fill="none" stroke="#fff" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M33 7H45A8.5 8.5 0 0 1 45 24H39M39 24H46A8.5 8.5 0 0 1 46 41H33" fill="none" stroke="#E8B03F" stroke-width="8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="brand-sep"></div>
            <div>
                <div class="brand-name">Farm</div>
                <div class="brand-sub">FAMILY FARM SYSTEM</div>
            </div>
        </div>

        <div class="hero">
            <h1>Bergabung dengan <span>F3 Family Farm</span>.</h1>
            <p>Buat akun untuk mulai mencatat panen telur, penjualan, dan keuangan peternakan.</p>
        </div>

        <div class="features">
            <div class="feature"><i class="bi bi-basket"></i> Panen Telur</div>
            <div class="feature"><i class="bi bi-cart3"></i> Penjualan</div>
            <div class="feature"><i class="bi bi-receipt"></i> Piutang</div>
        </div>
    </section>

    {{-- ===== Panel kanan ===== --}}
    <section class="form-panel">
        <div class="login-card">
            <h2>Daftar Akun</h2>
            <p class="sub">Isi data di bawah untuk membuat akun baru.</p>

            @if (session('error'))
                <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
            @endif

            <form action="{{ route('register.proses') }}" method="POST" autocomplete="off">
                @csrf

                <div class="field">
                    <label for="nama">Nama Lengkap</label>
                    <div class="input-icon">
                        <i class="bi bi-person"></i>
                        <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                               placeholder="Contoh: Budi Santoso" autofocus
                               class="@error('nama') is-invalid @enderror">
                    </div>
                    @error('nama') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="username">Username</label>
                    <div class="input-icon">
                        <i class="bi bi-at"></i>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                               placeholder="Tanpa spasi, contoh: budi" autocomplete="off"
                               class="@error('username') is-invalid @enderror">
                    </div>
                    @error('username') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="input-icon">
                        <i class="bi bi-key"></i>
                        <input type="password" id="password" name="password"
                               placeholder="Minimal 6 karakter" autocomplete="new-password"
                               class="@error('password') is-invalid @enderror">
                        <button type="button" class="toggle-pw" data-target="password" title="Lihat password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Ulangi Password</label>
                    <div class="input-icon">
                        <i class="bi bi-key-fill"></i>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Ketik ulang password" autocomplete="new-password">
                        <button type="button" class="toggle-pw" data-target="password_confirmation" title="Lihat password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-person-plus"></i> Daftar
                </button>
            </form>

            <p class="switch">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>

            <p class="foot">&copy; {{ date('Y') }} F3 Family Farm</p>
        </div>
    </section>

    <script>
        document.querySelectorAll('.toggle-pw').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(btn.dataset.target);
                const icon  = btn.querySelector('i');
                const lihat = input.type === 'password';
                input.type = lihat ? 'text' : 'password';
                icon.className = lihat ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        });
    </script>
</body>
</html>