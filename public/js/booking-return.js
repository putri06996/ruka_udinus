
document.addEventListener('DOMContentLoaded', function () {

    const photoInput = document.getElementById('returnPhoto');
    const preview = document.getElementById('returnPhotoPreview');
    const uploadText = document.getElementById('returnUploadText');
    const uploadBox = document.getElementById('returnUploadBox');

    const form = document.getElementById('returnBookingForm');
    const submitButton = document.getElementById('returnSubmitButton');

    if (photoInput) {

        photoInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) return;

            const allowedTypes = [
                'image/jpeg',
                'image/png'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Foto harus berformat JPG atau PNG.');
                this.value = '';
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran foto maksimal 5 MB.');
                this.value = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {

                preview.src = event.target.result;
                preview.style.display = 'block';

                uploadText.textContent = file.name;

                uploadBox.style.borderColor = '#2673c5';
            };

            reader.readAsDataURL(file);

        });

    }

    if (form) {

        form.addEventListener('submit', function (event) {

            if (!form.checkValidity()) {
                return;
            }

            const confirmed = confirm(
                'Apakah kamu yakin ingin mengirim konfirmasi pengembalian?'
            );

            if (!confirmed) {
                event.preventDefault();
                return;
            }

            submitButton.disabled = true;

            submitButton.querySelector('span').textContent =
                'Mengirim Pengembalian...';

        });

    }

});