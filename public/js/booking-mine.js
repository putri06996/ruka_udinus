document.addEventListener('DOMContentLoaded', function () {

    const detailModal = document.getElementById('bookingDetailModal');

    const closeDetailButton = document.getElementById('closeBookingDetail');
    const closeDetailFooter = document.getElementById('closeBookingDetailFooter');

    const detailTitle = document.getElementById('detailTitle');
    const detailOrganization = document.getElementById('detailOrganization');
    const detailRoom = document.getElementById('detailRoom');
    const detailDate = document.getElementById('detailDate');
    const detailTime = document.getElementById('detailTime');
    const detailType = document.getElementById('detailType');
    const detailStatus = document.getElementById('detailStatus');
    const detailParticipants = document.getElementById('detailParticipants');
    const detailDescription = document.getElementById('detailDescription');

    let previousBodyOverflow = '';

    function openDetailModal(button) {
        if (!detailModal) return;

        detailTitle.textContent = button.dataset.title || '-';
        detailOrganization.textContent = button.dataset.organization || '-';
        detailRoom.textContent = button.dataset.room || '-';
        detailDate.textContent = button.dataset.date || '-';
        detailTime.textContent = button.dataset.time || '-';
        detailType.textContent = button.dataset.type || '-';
        detailStatus.textContent = button.dataset.status || '-';
        detailParticipants.textContent =
            button.dataset.participants
                ? button.dataset.participants + ' orang'
                : '-';

        detailDescription.textContent =
            button.dataset.description || '-';

        previousBodyOverflow = document.body.style.overflow;

        detailModal.classList.add('show');
        document.body.style.overflow = 'hidden';

        if (closeDetailButton) {
            closeDetailButton.focus();
        }
    }

    function closeDetailModal() {
        if (!detailModal) return;

        detailModal.classList.remove('show');
        document.body.style.overflow = previousBodyOverflow;
    }

    // Event untuk semua tombol Lihat Detail
    document.querySelectorAll('.view-booking-detail').forEach(function (button) {
        button.addEventListener('click', function () {
            openDetailModal(this);
        });
    });

    // Tombol silang
    if (closeDetailButton) {
        closeDetailButton.addEventListener('click', closeDetailModal);
    }

    // Tombol Tutup
    if (closeDetailFooter) {
        closeDetailFooter.addEventListener('click', closeDetailModal);
    }

    // Klik area luar modal
    if (detailModal) {
        detailModal.addEventListener('click', function (event) {
            if (event.target === detailModal) {
                closeDetailModal();
            }
        });
    }

    // Tombol Escape
    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            detailModal &&
            detailModal.classList.contains('show')
        ) {
            closeDetailModal();
        }
    });


    /* =====================================================
       VALIDASI RENTANG TANGGAL
    ===================================================== */

    const startDateInput = document.querySelector(
        'input[name="start_date"]'
    );

    const endDateInput = document.querySelector(
        'input[name="end_date"]'
    );

    function validateDateRange() {
        if (!startDateInput || !endDateInput) return true;

        const startDate = startDateInput.value;
        const endDate = endDateInput.value;

        endDateInput.setCustomValidity('');

        if (startDate && endDate && endDate < startDate) {
            endDateInput.setCustomValidity(
                'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.'
            );

            endDateInput.reportValidity();
            return false;
        }

        return true;
    }

    if (startDateInput && endDateInput) {

        startDateInput.addEventListener('change', function () {
            if (this.value) {
                endDateInput.min = this.value;
            } else {
                endDateInput.removeAttribute('min');
            }

            validateDateRange();
        });

        endDateInput.addEventListener('change', validateDateRange);

        if (startDateInput.value) {
            endDateInput.min = startDateInput.value;
        }
    }

    const filterForm = document.querySelector('.my-booking-filter');

    if (filterForm) {
        filterForm.addEventListener('submit', function (event) {
            if (!validateDateRange()) {
                event.preventDefault();
            }
        });
    }


    /* =====================================================
       FILTER SEARCH: ENTER UNTUK MENCARI
    ===================================================== */

    const searchInput = document.getElementById('searchBooking');

    if (searchInput && filterForm) {
        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();

                if (validateDateRange()) {
                    filterForm.submit();
                }
            }
        });
    }

});
