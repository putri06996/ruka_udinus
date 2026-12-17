<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk ke RUKA | UDINUS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<div class="login-page">

    {{-- PANEL KIRI --}}
    <section class="login-visual">

        <div class="visual-background"></div>
        <div class="visual-shade"></div>

        <div class="visual-brand">

            <div class="visual-brand-icon">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6M3 8h18"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>
                </svg>
            </div>

            <div class="visual-brand-copy">
                <div class="visual-brand-title">
                    <strong>RUKA</strong>
                    <span>FTC SYSTEM</span>
                </div>

                <p>Sistem Informasi Peminjaman Ruang FTC UDINUS</p>
            </div>

        </div>

        <div class="visual-message">

            <div class="visual-eyebrow">
                <span class="eyebrow-dot"></span>
                Portal Administrasi Terintegrasi
            </div>

            <h1>Kelola peminjaman ruang dengan mudah dan teratur.</h1>

            <p>
                RUKA membantu mahasiswa, organisasi mahasiswa, dan petugas TU
                dalam mengelola peminjaman ruang di Fakultas Teknologi Cerdas UDINUS.
            </p>

        </div>

        <div class="visual-bottom">
            <span>FAKULTAS TEKNOLOGI CERDAS</span>
            <span class="visual-bottom-dot"></span>
            <span>UNIVERSITAS DIAN NUSWANTORO</span>
        </div>

    </section>


    {{-- PANEL KANAN --}}
    <section class="login-panel">

        <div class="login-card">

            <div class="card-top-line"></div>

            <div class="portal-badge">
                <span></span>
                Portal Masuk RUKA
            </div>

            <div class="card-heading">
                <h2>Masuk ke RUKA</h2>

                <p>
                    Silakan login dengan akun Anda untuk mengakses
                    Sistem Informasi Peminjaman Ruang FTC UDINUS.
                </p>
            </div>


            {{-- PESAN PENDAFTARAN BERHASIL --}}
            @if (session('success'))
                <div class="login-success" role="alert">
                    <svg viewBox="0 0 24 24" fill="none">
                        <circle cx="12" cy="12" r="9"
                            stroke="currentColor" stroke-width="1.8"/>
                        <path d="m8 12 2.5 2.5L16 9"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>
                    </svg>

                    <span>{{ session('success') }}</span>
                </div>
            @endif


            {{-- FORM LOGIN --}}
            <form
                action="{{ route('login.authenticate') }}"
                method="POST"
                class="login-form"
                id="loginForm"
            >
                @csrf

                {{-- ERROR --}}
                @if ($errors->any())
                    <div class="login-error" role="alert">

                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="9"
                                stroke="currentColor"
                                stroke-width="1.8"/>

                            <path d="M12 8v5M12 16.5h.01"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"/>
                        </svg>

                        <span>{{ $errors->first() }}</span>

                    </div>
                @endif


                {{-- EMAIL / NIM --}}
                <div class="form-group">

                    <div class="form-label-row">
                        <label for="login">Email Akun / NIM</label>
                        <span class="form-hint">Email atau NIM terdaftar</span>
                    </div>

                    <div class="form-input">

                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="5" width="18" height="14" rx="2"
                                stroke="currentColor" stroke-width="1.7"/>

                            <path d="m3 7 9 6 9-6"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>
                        </svg>

                        <input
                            type="text"
                            name="login"
                            id="login"
                            value="{{ old('login') }}"
                            placeholder="Masukkan email atau NIM"
                            autocomplete="username"
                            required
                            autofocus
                        >

                    </div>
                </div>


                {{-- PASSWORD --}}
                <div class="form-group password-group">

                    <div class="form-label-row">
                        <label for="password">Password</label>
                    </div>

                    <div class="form-input">

                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="4" y="10" width="16" height="11" rx="2"
                                stroke="currentColor" stroke-width="1.7"/>

                            <path d="M8 10V7a4 4 0 0 1 8 0v3"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"/>

                            <path d="M12 14v3"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"/>
                        </svg>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Masukkan password akun"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                        >
                            <svg id="passwordEye" viewBox="0 0 24 24" fill="none">

                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"
                                    stroke="currentColor"
                                    stroke-width="1.7"/>

                                <circle cx="12" cy="12" r="3"
                                    stroke="currentColor"
                                    stroke-width="1.7"/>

                            </svg>
                        </button>

                    </div>
                </div>


                {{-- INGAT SAYA --}}
                <div class="form-options">

                    <label class="remember-option">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        <span>Ingat saya</span>

                    </label>

                </div>


                {{-- TOMBOL LOGIN --}}
                <button
                    type="submit"
                    class="login-submit"
                    id="loginSubmit"
                >

                    <span>Masuk Sekarang</span>

                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14M13 6l6 6-6 6"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>
                    </svg>

                </button>

            </form>


            {{-- TOMBOL DAFTAR --}}
            <div class="register-prompt">

                <span>Belum memiliki akun?</span>

                <a href="{{ route('register') }}" class="register-button">
                    Daftar Akun

                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14M13 6l6 6-6 6"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>
                    </svg>

                </a>

            </div>


            {{-- INFORMASI --}}
            <div class="login-information">

                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="9"
                        stroke="currentColor"
                        stroke-width="1.8"/>

                    <path d="M12 11v5M12 8h.01"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"/>
                </svg>

                <p>
                    Gunakan akun yang telah terdaftar untuk mengakses sistem RUKA
                    sesuai hak akses pengguna.
                </p>

            </div>


            {{-- FOOTER --}}
            <div class="login-footer">

                <a href="#">Panduan Sistem</a>
                <span>•</span>
                <a href="#">Kebijakan Ruang</a>
                <span>•</span>
                <a href="#">Bantuan TU</a>

            </div>

        </div>

    </section>

</div>

<script src="{{ asset('js/login.js') }}" defer></script>

</body>
</html>
