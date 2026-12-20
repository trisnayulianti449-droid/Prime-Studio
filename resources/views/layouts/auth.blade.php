<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Prime Studio')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --teal-primary: #0d9488;
            --teal-dark: #0f766e;
            --teal-soft: #f0fdfa;
            --blue-accent: #0284c7;
            --slate-dark: #0f172a;
            --slate-body: #334155;
            --slate-muted: #64748b;
            --grey-border: #e2e8f0;
        }

        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            min-height: 100vh;
            background: linear-gradient(180deg, #f0fdfa 0%, #f4f7f9 260px);
            color: var(--slate-dark);
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        /* NAVBAR ATAS MODERN */
        .auth-navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--grey-border);
            padding: 12px 0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }
        .brand-logo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--slate-dark);
        }
        .brand-logo img {
            height: 44px;
            width: auto;
            object-fit: contain;
        }
        .brand-text { display: flex; flex-direction: column; line-height: 1.1; }
        .brand-name { font-weight: 800; font-size: 1.15rem; color: var(--slate-dark); letter-spacing: -.3px; }
        .brand-sub { font-size: .68rem; font-weight: 700; letter-spacing: .8px; color: var(--teal-primary); text-transform: uppercase; }

        .nav-right-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            color: #475569;
            font-weight: 600;
            font-size: .86rem;
            padding: 8px 14px;
            border-radius: 10px;
            transition: .2s;
        }
        .nav-right-link:hover {
            background: var(--teal-soft);
            color: var(--teal-dark);
        }

        /* AREA UTAMA */
        .auth-main {
            flex: 1;
            display: flex;
            align-items: center;
            padding: 30px 0;
        }

        /* SATU KARTU DUA KOLOM */
        .auth-shell {
            background: #ffffff;
            border: 1px solid var(--grey-border);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 18px 48px rgba(15, 23, 42, 0.08);
        }

        .auth-form-side {
            padding: 36px 34px;
        }

        /* SISI KANAN: FOTO + OVERLAY CAPTION */
        .auth-photo-side {
            position: relative;
            height: 100%;
            min-height: 480px;
            background: #0f172a;
            overflow: hidden;
        }
        .auth-photo-side img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }
        .auth-photo-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15,23,42,0) 35%, rgba(15,23,42,0.85) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 26px 24px;
            color: #fff;
        }
        .auth-photo-overlay .eyebrow {
            color: #5eead4;
            margin-bottom: 4px;
        }
        .auth-photo-overlay h5 {
            font-weight: 800;
            font-size: 1.25rem;
            margin-bottom: 6px;
        }
        .auth-photo-overlay p {
            font-size: .84rem;
            color: rgba(255,255,255,.82);
            margin-bottom: 0;
            line-height: 1.55;
        }

        .eyebrow {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--teal-primary);
            margin-bottom: 5px;
        }
        .auth-title {
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1.2;
            color: var(--slate-dark);
            margin-bottom: 8px;
        }
        .auth-desc {
            color: var(--slate-muted);
            font-size: .9rem;
            line-height: 1.55;
            margin-bottom: 22px;
        }

        /* FORM */
        .form-label {
            font-weight: 600;
            font-size: .84rem;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-control {
            border-radius: 11px;
            padding: 10px 14px;
            border: 1.5px solid #e2e8f0;
            font-size: .94rem;
            height: 44px;
            background: #fff;
        }
        .form-control:focus {
            border-color: var(--teal-primary);
            box-shadow: 0 0 0 .2rem rgba(13, 148, 136, 0.14);
        }
        .input-icon-group { position: relative; }
        .input-icon-group > i.prefix-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: .92rem;
            pointer-events: none;
        }
        .input-icon-group .form-control {
            padding-left: 40px;
            padding-right: 40px;
        }
        .btn-toggle-pass {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748b;
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn-toggle-pass:hover { color: var(--slate-dark); background: #f1f5f9; }

        .form-control:-webkit-autofill,
        .form-control:-webkit-autofill:hover,
        .form-control:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
            -webkit-text-fill-color: #0f172a !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--teal-primary), var(--blue-accent));
            color: #fff;
            border: none;
            border-radius: 11px;
            padding: 11px 18px;
            font-weight: 700;
            font-size: .92rem;
            width: 100%;
            height: 46px;
            transition: .2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-submit:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(13, 148, 136, 0.28);
        }

        .auth-link {
            color: var(--teal-dark);
            font-weight: 700;
            text-decoration: none;
        }
        .auth-link:hover { text-decoration: underline; }

        .auth-footer {
            text-align: center;
            font-size: .78rem;
            color: #94a3b8;
            padding: 18px 0 22px;
        }

        @media (max-width: 991.98px) {
            .auth-photo-side {
                min-height: 300px;
            }
            .auth-form-side { padding: 26px 22px; }
        }
    </style>
</head>
<body>

<nav class="auth-navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ url('/') }}" class="brand-logo">
            <img src="{{ asset('images/logo2.jpeg') }}?v={{ time() }}"
                 alt="Logo Prime Studio"
                 onerror="this.onerror=null;this.src='{{ asset('images/prime-studio.jpeg') }}';">
            <div class="brand-text">
                <span class="brand-name">Prime Studio</span>
                <span class="brand-sub">Photography</span>
            </div>
        </a>
        </a>
    </div>
</nav>

<main class="auth-main">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="auth-shell">
            <div class="row g-0">
                {{-- KIRI: FORM --}}
                <div class="col-lg-6">
                    <div class="auth-form-side">
                        @yield('content')
                    </div>
                </div>

                {{-- KANAN: FOTO DENGAN OVERLAY CAPTION --}}
                <div class="col-lg-6">
                    <div class="auth-photo-side">
                        <img src="{{ asset('images/prime-studio.jpeg') }}?v={{ time() }}"
                             alt="Prime Studio"
                             onerror="this.onerror=null;this.src='{{ asset('images/logo2.jpeg') }}';">
                        <div class="auth-photo-overlay">
                            <div class="eyebrow">Momenmu, Ceritamu.</div>
                            <h5>Abadikan Momen Terbaikmu</h5>
                            <p>
                                Dari cerita sendiri hingga hangatnya keluarga. Ciptakan kenangan yang terasa seperti dirimu, bersama Prime Studio.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="auth-footer">
            &copy; {{ date('Y') }} Prime Studio &bull; Studio nyaman &bull; Fotografer profesional &bull; Booking mudah
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        if (input.type === 'password') {
            input.type = 'text';
            btn.innerHTML = '<i class="bi bi-eye-slash"></i>';
        } else {
            input.type = 'password';
            btn.innerHTML = '<i class="bi bi-eye"></i>';
        }
    }
</script>
</body>
</html>