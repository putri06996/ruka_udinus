document.addEventListener('DOMContentLoaded', function () {

    /* ==========================================
       TAMPILKAN / SEMBUNYIKAN PASSWORD
    ========================================== */

    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const passwordEye = document.getElementById('passwordEye');

    if (togglePassword && passwordInput && passwordEye) {

        togglePassword.addEventListener('click', function () {

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            togglePassword.setAttribute(
                'aria-label',
                isHidden ? 'Sembunyikan password' : 'Tampilkan password'
            );

            passwordEye.innerHTML = isHidden
                ? `
                    <path d="M3 3l18 18"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"/>

                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"/>

                    <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3 3.8"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"/>

                    <path d="M6.6 6.6C3.5 8.4 2 12 2 12s3.5 7 10 7c1 0 2-.2 2.9-.5"
                        stroke="currentColor"
                        stroke-width="1.7"
                        stroke-linecap="round"/>
                `
                : `
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"
                        stroke="currentColor"
                        stroke-width="1.7"/>

                    <circle cx="12" cy="12" r="3"
                        stroke="currentColor"
                        stroke-width="1.7"/>
                `;
        });
    }


    /* ==========================================
       CEGAH DOUBLE SUBMIT LOGIN
    ========================================== */

    const loginForm = document.getElementById('loginForm');
    const loginSubmit = document.getElementById('loginSubmit');

    if (loginForm && loginSubmit) {

        loginForm.addEventListener('submit', function () {

            if (!loginForm.checkValidity()) {
                return;
            }

            loginSubmit.disabled = true;

            const buttonText = loginSubmit.querySelector('span');

            if (buttonText) {
                buttonText.textContent = 'Memeriksa akun...';
            }
        });
    }


    /* ==========================================
       CEGAH DOUBLE SUBMIT PENDAFTARAN
    ========================================== */

    const registerForm = document.getElementById('registerForm');
    const registerSubmit = document.getElementById('registerSubmit');

    if (registerForm && registerSubmit) {

        registerForm.addEventListener('submit', function () {

            if (!registerForm.checkValidity()) {
                return;
            }

            registerSubmit.disabled = true;

            const buttonText = registerSubmit.querySelector('span');

            if (buttonText) {
                buttonText.textContent = 'Mendaftarkan akun...';
            }
        });
    }

});
