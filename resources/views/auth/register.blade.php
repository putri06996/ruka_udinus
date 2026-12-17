<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Akun | RUKA UDINUS</title>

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
                <svg viewBox="0 0 24 24" fill="none">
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
                Pendaftaran Pengguna Baru
            </div>

            <h1>Mulai gunakan fasilitas ruang FTC UDINUS.</h1>

            <p>
                Buat akun RUKA untuk melihat informasi ruangan,
                memeriksa jadwal ketersediaan, dan mengajukan
                peminjaman ruang secara online.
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

        <div class="login-card register-card">

            <div class="card-top-line"></div>

            <div class="portal-badge">
                <span></span>
                Pendaftaran Akun RUKA
            </div>

            <div class="card-heading">

                <h2>Buat Akun Baru</h2>

                <p>
                    Lengkapi informasi berikut untuk membuat
                    akun Sistem Informasi Peminjaman Ruang FTC UDINUS.
                </p>

            </div>


            {{-- ERROR VALIDASI --}}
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

                    <div>
                        <strong>Periksa kembali data pendaftaran.</strong>

                        <ul class="register-error-list">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>

                </div>

            @endif


            {{-- FORM PENDAFTARAN --}}
            <form
                action="{{ route('register.store') }}"
                method="POST"
                class="login-form"
                id="registerForm"
            >

                @csrf


                {{-- NAMA --}}
                <div class="form-group">

                    <div class="form-label-row">
                        <label for="name">Nama Lengkap</label>
                    </div>

                    <div class="form-input">

                        <svg viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="8" r="4"
                                stroke="currentColor"
                                stroke-width="1.7"/>

                            <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"/>
                        </svg>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama lengkap"
                            autocomplete="name"
                            required
                        >

                    </div>

                </div>


                {{-- NIM --}}
                <div class="form-group">

                    <div class="form-label-row">
                        <label for="nim">NIM</label>
                    </div>

                    <div class="form-input">

                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="4" width="18" height="16" rx="2"
                                stroke="currentColor"
                                stroke-width="1.7"/>

                            <path d="M7 9h10M7 13h10M7 17h5"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"/>
                        </svg>

                        <input
                            type="text"
                            name="nim"
                            id="nim"
                            value="{{ old('nim') }}"
                            placeholder="Masukkan NIM"
                            required
                        >

                    </div>

                </div>


                {{-- EMAIL --}}
                <div class="form-group">

                    <div class="form-label-row">
                        <label for="email">Email</label>
                    </div>

                    <div class="form-input">

                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="3" y="5" width="18" height="14" rx="2"
                                stroke="currentColor"
                                stroke-width="1.7"/>

                            <path d="m3 7 9 6 9-6"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"/>
                        </svg>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email aktif"
                            autocomplete="email"
                            required
                        >

                    </div>

                </div>


                {{-- PASSWORD --}}
                <div class="form-group">

                    <div class="form-label-row">
                        <label for="password">Password</label>
                    </div>

                    <div class="form-input">

                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="4" y="10" width="16" height="11" rx="2"
                                stroke="currentColor"
                                stroke-width="1.7"/>

                            <path d="M8 10V7a4 4 0 0 1 8 0v3"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"/>
                        </svg>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            required
                        >

                    </div>

                </div>


                {{-- KONFIRMASI PASSWORD --}}
                <div class="form-group">

                    <div class="form-label-row">
                        <label for="password_confirmation">
                            Konfirmasi Password
                        </label>
                    </div>

                    <div class="form-input">

                        <svg viewBox="0 0 24 24" fill="none">
                            <rect x="4" y="10" width="16" height="11" rx="2"
                                stroke="currentColor"
                                stroke-width="1.7"/>

                            <path d="M8 10V7a4 4 0 0 1 8 0v3"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"/>
                        </svg>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            placeholder="Masukkan ulang password"
                            autocomplete="new-password"
                            required
                        >

                    </div>

                </div>


                {{-- INFORMASI ROLE --}}
                <div class="login-information register-role-info">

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
                        Akun baru otomatis terdaftar sebagai
                        <strong>Mahasiswa</strong>. Pengaturan hak akses
                        lainnya hanya dapat dilakukan oleh Admin.
                    </p>

                </div>


                {{-- SUBMIT --}}
                <button
                    type="submit"
                    class="login-submit"
                    id="registerSubmit"
                >

                    <span>Daftar Sekarang</span>

                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M5 12h14M13 6l6 6-6 6"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>
                    </svg>

                </button>

            </form>


            {{-- KEMBALI KE LOGIN --}}
            <div class="register-prompt">

                <span>Sudah memiliki akun?</span>

                <a href="{{ route('login') }}" class="register-button">
                    Masuk Sekarang
                </a>

            </div>


            <div class="login-footer">
                <span>© {{ date('Y') }} RUKA FTC UDINUS</span>
            </div>

        </div>

    </section>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('registerForm');
    const button = document.getElementById('registerSubmit');

    if (form && button) {

        form.addEventListener('submit', function () {

            if (!form.checkValidity()) {
                return;
            }

            button.disabled = true;

            const buttonText = button.querySelector('span');

            if (buttonText) {
                buttonText.textContent = 'Mendaftarkan akun...';
            }

        });

    }

});
</script>

</body>
</html>
