document.addEventListener('DOMContentLoaded', function () {

    const historyModal = document.getElementById('historyDetailModal');

    const closeHistoryButton = document.getElementById('closeHistoryModal');
    const closeHistoryFooter = document.getElementById('closeHistoryModalFooter');

    const historyFields = {
        reference: document.getElementById('historyDetailReference'),
        title: document.getElementById('historyDetailTitle'),
        organization: document.getElementById('historyDetailOrganization'),
        room: document.getElementById('historyDetailRoom'),
        date: document.getElementById('historyDetailDate'),
        time: document.getElementById('historyDetailTime'),
        participants: document.getElementById('historyDetailParticipants'),
        type: document.getElementById('historyDetailType'),
        contact: document.getElementById('historyDetailContact'),
        phone: document.getElementById('historyDetailPhone'),
        semester: document.getElementById('historyDetailSemester'),
        academicYear: document.getElementById('historyDetailAcademicYear'),
        description: document.getElementById('historyDetailDescription')
    };

    let previousBodyOverflow = '';

    function setText(element, value) {
        if (element) {
            element.textContent = value || '-';
        }
    }

    function openHistoryModal(button) {
        if (!historyModal) return;

        setText(historyFields.reference, button.dataset.reference);
        setText(historyFields.title, button.dataset.title);
        setText(historyFields.organization, button.dataset.organization);
        setText(historyFields.room, button.dataset.room);
        setText(historyFields.date, button.dataset.date);
        setText(historyFields.time, button.dataset.time);

        setText(
            historyFields.participants,
            button.dataset.participants
                ? button.dataset.participants + ' orang'
                : '-'
        );

        setText(historyFields.type, button.dataset.type);
        setText(historyFields.contact, button.dataset.contact);
        setText(historyFields.phone, button.dataset.phone);
        setText(historyFields.semester, button.dataset.semester);
        setText(historyFields.academicYear, button.dataset.academicYear);
        setText(historyFields.description, button.dataset.description);

        previousBodyOverflow = document.body.style.overflow;

        historyModal.classList.add('show');
        document.body.style.overflow = 'hidden';

        if (closeHistoryButton) {
            closeHistoryButton.focus();
        }
    }

    function closeHistoryModal() {
        if (!historyModal) return;

        historyModal.classList.remove('show');
        document.body.style.overflow = previousBodyOverflow;
    }

    // Tombol Lihat Detail
    document.querySelectorAll('.history-detail-button').forEach(function (button) {
        button.addEventListener('click', function () {
            openHistoryModal(this);
        });
    });

    // Tombol silang
    if (closeHistoryButton) {
        closeHistoryButton.addEventListener('click', closeHistoryModal);
    }

    // Tombol Tutup
    if (closeHistoryFooter) {
        closeHistoryFooter.addEventListener('click', closeHistoryModal);
    }

    // Klik area di luar modal
    if (historyModal) {
        historyModal.addEventListener('click', function (event) {
            if (event.target === historyModal) {
                closeHistoryModal();
            }
        });
    }


    const accountModal = document.getElementById('accountModal');

    const openAccountButton = document.getElementById('openAccountSettings');
    const closeAccountButton = document.getElementById('closeAccountModal');
    const cancelAccountButton = document.getElementById('cancelAccountModal');

    let accountPreviousOverflow = '';

    function openAccountModal() {
        if (!accountModal) return;

        accountPreviousOverflow = document.body.style.overflow;

        accountModal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeAccountModal() {
        if (!accountModal) return;

        accountModal.classList.remove('show');
        document.body.style.overflow = accountPreviousOverflow;
    }

    if (openAccountButton) {
        openAccountButton.addEventListener('click', function () {
            openAccountModal();
        });
    }

    if (closeAccountButton) {
        closeAccountButton.addEventListener('click', closeAccountModal);
    }

    if (cancelAccountButton) {
        cancelAccountButton.addEventListener('click', closeAccountModal);
    }

    if (accountModal) {
        accountModal.addEventListener('click', function (event) {
            if (event.target === accountModal) {
                closeAccountModal();
            }
        });
    }


    document.addEventListener('keydown', function (event) {

        if (event.key !== 'Escape') return;

        if (
            historyModal &&
            historyModal.classList.contains('show')
        ) {
            closeHistoryModal();
            return;
        }

        if (
            accountModal &&
            accountModal.classList.contains('show')
        ) {
            closeAccountModal();
        }
    });

    const historySearch = document.getElementById('historySearch');
    const historyMonth = document.getElementById('historyMonth');
    const historyYear = document.getElementById('historyYear');

    const historyFilterForm = document.querySelector('.history-filter');

    // Cari dengan tombol Enter
    if (historySearch && historyFilterForm) {
        historySearch.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                historyFilterForm.submit();
            }
        });
    }

    // Filter bulan
    if (historyMonth && historyFilterForm) {
        historyMonth.addEventListener('change', function () {
            historyFilterForm.submit();
        });
    }

    // Filter tahun
    if (historyYear && historyFilterForm) {
        historyYear.addEventListener('change', function () {
            historyFilterForm.submit();
        });
    }


    const accountHasErrors =
        document.querySelector('#accountModal .form-error') !== null;

    if (accountHasErrors && accountModal) {
        openAccountModal();
    }

});
