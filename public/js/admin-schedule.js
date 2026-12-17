document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // =====================================================
    // TOPBAR: DROPDOWN NOTIFIKASI DAN PROFIL
    // Hanya script ini yang mengatur interaksi topbar halaman ini.
    // =====================================================

    const notificationButton = document.getElementById('adminNotificationButton');
    const notificationPanel = document.getElementById('adminNotificationPanel');
    const profileButton = document.getElementById('adminProfileButton');
    const profilePanel = document.getElementById('adminProfilePanel');

    function closeDropdowns() {
        notificationPanel?.classList.remove('show');
        profilePanel?.classList.remove('show');
        notificationButton?.setAttribute('aria-expanded', 'false');
        profileButton?.setAttribute('aria-expanded', 'false');
    }

    function toggleDropdown(button, panel, otherButton, otherPanel) {
        if (!button || !panel) return;

        const shouldOpen = !panel.classList.contains('show');
        otherPanel?.classList.remove('show');
        otherButton?.setAttribute('aria-expanded', 'false');
        panel.classList.toggle('show', shouldOpen);
        button.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
    }

    notificationButton?.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        toggleDropdown(notificationButton, notificationPanel, profileButton, profilePanel);
    });

    profileButton?.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        toggleDropdown(profileButton, profilePanel, notificationButton, notificationPanel);
    });

    notificationPanel?.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    profilePanel?.addEventListener('click', function (event) {
        event.stopPropagation();
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.dropdown-wrapper')) closeDropdowns();
    });

    // =====================================================
    // MODAL PENGATURAN AKUN
    // =====================================================

    const accountModal = document.getElementById('adminAccountModal');
    const openAccountButtons = [
        document.getElementById('openAccountSettings'),
        document.getElementById('openAccountSettingsDropdown')
    ];
    const closeAccountButtons = [
        document.getElementById('closeAdminAccountModal'),
        document.getElementById('cancelAdminAccountModal')
    ];

    function openAccountModal(event) {
        event?.preventDefault();
        event?.stopPropagation();

        if (!accountModal) {
            console.error('RUKA: elemen #adminAccountModal tidak ditemukan.');
            return;
        }

        closeDropdowns();
        accountModal.classList.add('show');
        accountModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeAccountModal() {
        if (!accountModal) return;
        accountModal.classList.remove('show');
        accountModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    openAccountButtons.forEach(function (button) {
        button?.addEventListener('click', openAccountModal);
    });

    closeAccountButtons.forEach(function (button) {
        button?.addEventListener('click', function (event) {
            event.preventDefault();
            closeAccountModal();
        });
    });

    accountModal?.addEventListener('click', function (event) {
        if (event.target === accountModal) closeAccountModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDropdowns();
            closeAccountModal();
        }
    });

    // =====================================================
    // CHECKBOX PILIH SEMUA
    // =====================================================

    const selectAll = document.getElementById('selectAllBookings');
    const rowCheckboxes = Array.from(document.querySelectorAll('.booking-row-checkbox'));
    const selectedCount = document.getElementById('selectedBookingCount');

    function updateSelectedCount() {
        const checkedCount = rowCheckboxes.filter(checkbox => checkbox.checked).length;

        if (selectedCount) selectedCount.textContent = checkedCount + ' terpilih';

        if (selectAll) {
            selectAll.checked = rowCheckboxes.length > 0 && checkedCount === rowCheckboxes.length;
            selectAll.indeterminate = checkedCount > 0 && checkedCount < rowCheckboxes.length;
        }
    }

    selectAll?.addEventListener('change', function () {
        rowCheckboxes.forEach(checkbox => { checkbox.checked = this.checked; });
        updateSelectedCount();
    });

    rowCheckboxes.forEach(checkbox => checkbox.addEventListener('change', updateSelectedCount));

    // =====================================================
    // PENGURUTAN TABEL
    // =====================================================

    const sortSelect = document.getElementById('bookingSort');
    const tableBody = document.querySelector('#bookingDataTable tbody');

    if (sortSelect && tableBody) {
        const originalRows = Array.from(tableBody.querySelectorAll('tr'))
            .filter(row => row.querySelector('.booking-row-checkbox'));

        sortSelect.addEventListener('change', function () {
            const rows = [...originalRows];
            if (this.value === 'oldest') rows.reverse();
            rows.forEach(row => tableBody.appendChild(row));
        });
    }

    // =====================================================
    // EXPORT CSV
    // =====================================================

    const exportButton = document.getElementById('exportBookingsButton');

    exportButton?.addEventListener('click', function () {
        const table = document.getElementById('bookingDataTable');
        if (!table) return;

        const rows = Array.from(table.querySelectorAll('tr'));
        const csv = rows.map(row => {
            const cells = Array.from(row.querySelectorAll('th, td'))
                .filter(cell => !cell.classList.contains('check-column'));
            const exportCells = cells.slice(0, -1);

            return exportCells.map(cell => {
                const value = cell.innerText.replace(/\s+/g, ' ').trim();
                return '"' + value.replace(/"/g, '""') + '"';
            }).join(',');
        }).join('\n');

        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'data-pengajuan-ruka.csv';
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(url);
    });

    // =====================================================
    // PENCARIAN TABEL DARI KOLOM SEARCH TOPBAR
    // =====================================================

    const globalSearch = document.getElementById('adminGlobalSearch');

    globalSearch?.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        document.querySelectorAll('#bookingDataTable tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });

    console.log('RUKA Pengajuan Masuk: seluruh interaksi berhasil diinisialisasi.');
});

document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('scheduleModal');
    const form = document.getElementById('scheduleForm');
    const title = document.getElementById('scheduleModalTitle');
    const method = document.getElementById('scheduleMethod');
    const openButton = document.getElementById('openScheduleModal');
    const closeButtons = [document.getElementById('closeScheduleModal'), document.getElementById('cancelScheduleModal')];

    function openModal(date = '', booking = null) {
        form.reset();
        if (booking) {
            title.textContent = 'Edit Jadwal';
            form.action = "{{ url('/admin/jadwal') }}/" + encodeURIComponent(booking.id);
            method.value = 'PUT';
            document.getElementById('scheduleTitle').value = booking.title || '';
            document.getElementById('scheduleRoom').value = booking.roomId || '';
            document.getElementById('scheduleOrganization').value = booking.organization || '';
            document.getElementById('scheduleDate').value = booking.date || '';
            document.getElementById('scheduleStart').value = booking.start || '';
            document.getElementById('scheduleEnd').value = booking.end || '';
            document.getElementById('scheduleStatus').value = booking.status || 'approved';
        } else {
            title.textContent = 'Tambah Jadwal';
            form.action = "{{ route('admin.schedule.store') }}";
            method.value = 'POST';
            document.getElementById('scheduleDate').value = date || "{{ $selectedDate }}";
            document.getElementById('scheduleRoom').value = "{{ $selectedRoom->id ?? request('room') }}";
            document.getElementById('scheduleStatus').value = 'approved';
        }
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }
    openButton?.addEventListener('click', () => openModal());
    document.getElementById('addSelectedDate')?.addEventListener('click', () => openModal("{{ $selectedDate }}"));
    document.querySelectorAll('.schedule-add-day').forEach(button => button.addEventListener('click', () => openModal(button.dataset.date)));
    document.querySelectorAll('.gc-add-slot').forEach(button => button.addEventListener('click', () => { openModal(button.dataset.date); document.getElementById('scheduleStart').value = String(button.dataset.hour).padStart(2,'0') + ':00'; document.getElementById('scheduleEnd').value = String(Math.min(Number(button.dataset.hour)+1,23)).padStart(2,'0') + ':00'; }));
    document.querySelectorAll('.gc-event, .schedule-event, .schedule-event-trigger').forEach(button => button.addEventListener('click', () => {
        openModal('', {
            id: button.dataset.id, title: button.dataset.title, roomId: button.dataset.roomId,
            organization: button.dataset.organization, date: button.dataset.date,
            start: button.dataset.start, end: button.dataset.end, status: button.dataset.status
        });
    }));
    closeButtons.forEach(button => button?.addEventListener('click', closeModal));
    modal?.addEventListener('click', event => { if (event.target === modal) closeModal(); });
    document.addEventListener('keydown', event => { if (event.key === 'Escape') closeModal(); });
});
