document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('bookingForm');
    if (!form) return;

    const steps = [...document.querySelectorAll('.booking-step')];
    const stepItems = [...document.querySelectorAll('.step-item')];
    const nextButtons = document.querySelectorAll('.next-step');
    const previousButtons = document.querySelectorAll('.previous-step');
    const documentInputs = [...document.querySelectorAll('.document-input')];
    let currentStep = 0;

    const valueOf = (id) => {
        const el = document.getElementById(id);
        return el ? el.value.trim() : '';
    };

    function showStep(index) {
        currentStep = Math.max(0, Math.min(index, steps.length - 1));

        steps.forEach((step, i) => {
            const active = i === currentStep;
            step.hidden = !active;
            step.classList.toggle('active', active);
        });

        stepItems.forEach((item, i) => {
            item.classList.toggle('active', i === currentStep);
            item.classList.toggle('completed', i < currentStep);
            item.disabled = i > currentStep;
        });

        if (currentStep === 3) updateReview();

        const pageTop = document.querySelector('.booking-heading');
        if (pageTop) pageTop.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function validateStep(index) {
        const fields = [...steps[index].querySelectorAll('input, select, textarea')]
            .filter(el => el.hasAttribute('required') && !el.disabled);

        for (const field of fields) {
            if (!field.checkValidity()) {
                field.reportValidity();
                field.focus();
                return false;
            }
        }

        if (index === 1) {
            const start = valueOf('start_time');
            const end = valueOf('end_time');
            if (start && end && end <= start) {
                const endField = document.getElementById('end_time');
                endField.setCustomValidity('Waktu selesai harus setelah waktu mulai.');
                endField.reportValidity();
                endField.focus();
                endField.setCustomValidity('');
                return false;
            }
        }

        return true;
    }

    nextButtons.forEach(button => {
        button.addEventListener('click', () => {
            if (!validateStep(currentStep)) return;
            showStep(currentStep + 1);
        });
    });

    previousButtons.forEach(button => {
        button.addEventListener('click', () => showStep(currentStep - 1));
    });

    stepItems.forEach((button, index) => {
        button.addEventListener('click', () => {
            if (index <= currentStep) showStep(index);
        });
    });

    // Minimum tanggal mengikuti tanggal lokal perangkat.
    const dateInput = document.getElementById('booking_date');
    if (dateInput) {
        const now = new Date();
        const localDate = [
            now.getFullYear(),
            String(now.getMonth() + 1).padStart(2, '0'),
            String(now.getDate()).padStart(2, '0')
        ].join('-');
        dateInput.min = localDate;
    }

    // Informasi kapasitas jika atribut kapasitas tersedia pada option.
    const roomSelect = document.getElementById('room_id');
    const capacityHint = document.getElementById('roomCapacityHint');
    if (roomSelect && capacityHint) {
        roomSelect.addEventListener('change', () => {
            const selected = roomSelect.options[roomSelect.selectedIndex];
            capacityHint.textContent = selected && selected.value
                ? 'Ruangan dipilih: ' + selected.text.trim()
                : 'Pilih ruangan untuk melihat informasi kapasitas.';
        });
    }

    // Nama file ditampilkan di sebelah tombol upload.
    documentInputs.forEach(input => {
        input.addEventListener('change', () => {
            const row = input.closest('.document-upload-item');
            const label = row?.querySelector('.selected-file');
            const file = input.files?.[0];

            if (label) label.textContent = file ? file.name : 'Belum ada file';

            if (file && file.size > 5 * 1024 * 1024) {
                alert('Ukuran file maksimal 5 MB.');
                input.value = '';
                if (label) label.textContent = 'Belum ada file';
            }
        });
    });

    function updateReview() {
        const setText = (id, value) => {
            const el = document.getElementById(id);
            if (el) el.textContent = value || '-';
        };

        setText('reviewTitle', valueOf('title'));
        setText('reviewOrganization', valueOf('organization'));
        setText('reviewActivityType', valueOf('activity_type'));
        setText('reviewParticipants', valueOf('participant_count') ? valueOf('participant_count') + ' orang' : '');
        setText('reviewContact', valueOf('contact_name'));
        setText('reviewPhone', valueOf('contact_phone'));
        setText('reviewAcademicYear', valueOf('academic_year'));
        setText('reviewSemester', valueOf('semester'));
        setText('reviewDescription', valueOf('description'));

        const room = roomSelect?.options[roomSelect.selectedIndex];
        setText('reviewRoom', room && room.value ? room.text.trim() : '');

        const date = valueOf('booking_date');
        if (date) {
            const parsed = new Date(date + 'T00:00:00');
            setText('reviewDate', parsed.toLocaleDateString('id-ID', {
                weekday: 'long', day: '2-digit', month: 'long', year: 'numeric'
            }));
        } else {
            setText('reviewDate', '');
        }

        const start = valueOf('start_time');
        const end = valueOf('end_time');
        setText('reviewTime', start && end ? `${start} – ${end}` : '');

        const list = document.getElementById('reviewDocuments');
        if (list) {
            const selectedFiles = documentInputs
                .filter(input => input.files && input.files.length)
                .map(input => input.files[0].name);
            list.innerHTML = '';

            if (!selectedFiles.length) {
                const li = document.createElement('li');
                li.textContent = 'Belum ada dokumen yang dipilih.';
                list.appendChild(li);
            } else {
                selectedFiles.forEach(name => {
                    const li = document.createElement('li');
                    li.textContent = name;
                    list.appendChild(li);
                });
            }
        }
    }

    form.addEventListener('submit', event => {
        event.preventDefault();

        // Validasi semua tahapan sebelum dikirim.
        for (let i = 0; i < 3; i++) {
            if (!validateStep(i)) {
                showStep(i);
                return;
            }
        }

        const confirmation = document.getElementById('confirmAccuracy');
        if (!confirmation?.checked) {
            alert('Centang pernyataan konfirmasi sebelum mengirim pengajuan.');
            return;
        }

        // document_types[] dibuat mengikuti urutan file yang benar-benar dipilih.
        form.querySelectorAll('input[name="document_types[]"]').forEach(el => el.remove());

        documentInputs.forEach(input => {
            if (input.files && input.files.length) {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'document_types[]';
                hidden.value = input.dataset.documentType || 'dokumen_pendukung';
                form.appendChild(hidden);
            }
        });

        const submitButton = document.getElementById('submitBooking');
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Mengirim...';
        }

        form.submit();
    });

    showStep(0);
});
