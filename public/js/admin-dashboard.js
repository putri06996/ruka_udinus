
document.addEventListener('DOMContentLoaded', function () {

    // =========================================
    // DROPDOWN NOTIFIKASI DAN PROFIL
    // =========================================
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

    notificationButton?.addEventListener('click', function (event) {
        event.stopPropagation();

        const willOpen = !notificationPanel?.classList.contains('show');

        closeDropdowns();

        if (willOpen) {
            notificationPanel?.classList.add('show');
            notificationButton.setAttribute('aria-expanded', 'true');
        }
    });

    profileButton?.addEventListener('click', function (event) {
        event.stopPropagation();

        const willOpen = !profilePanel?.classList.contains('show');

        closeDropdowns();

        if (willOpen) {
            profilePanel?.classList.add('show');
            profileButton.setAttribute('aria-expanded', 'true');
        }
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.dropdown-wrapper')) {
            closeDropdowns();
        }
    });

    // =========================================
    // MODAL PENGATURAN AKUN
    // =========================================
    const accountModal = document.getElementById('adminAccountModal');

    const openAccountButtons = [
        document.getElementById('openAccountSettings'),
        document.getElementById('openAccountSettingsDropdown')
    ];

    const closeAccountButtons = [
        document.getElementById('closeAdminAccountModal'),
        document.getElementById('cancelAdminAccountModal')
    ];

    function openAccountModal() {
        accountModal?.classList.add('show');
        document.body.style.overflow = 'hidden';
        closeDropdowns();
    }

    function closeAccountModal() {
        accountModal?.classList.remove('show');
        document.body.style.overflow = '';
    }

    openAccountButtons.forEach(button => {
        button?.addEventListener('click', openAccountModal);
    });

    closeAccountButtons.forEach(button => {
        button?.addEventListener('click', closeAccountModal);
    });

    accountModal?.addEventListener('click', function (event) {
        if (event.target === accountModal) {
            closeAccountModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDropdowns();
            closeAccountModal();
        }
    });

    // =========================================
    // PENCARIAN TABEL PENGAJUAN
    // =========================================
    const globalSearch = document.getElementById('adminGlobalSearch');
    const recentTable = document.getElementById('adminRecentTable');

    if (globalSearch && recentTable) {
        const rows = Array.from(
            recentTable.querySelectorAll('tbody tr')
        );

        globalSearch.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();

            rows.forEach(row => {
                row.style.display = row.textContent
                    .toLowerCase()
                    .includes(keyword) ? '' : 'none';
            });
        });
    }

    // =========================================
    // GRAFIK STATISTIK JENIS KEGIATAN
    // =========================================
    const activityCanvas = document.getElementById('adminActivityChart');

    if (activityCanvas && typeof Chart !== 'undefined') {
        const labels = JSON.parse(
            activityCanvas.dataset.labels || '[]'
        );

        const values = JSON.parse(
            activityCanvas.dataset.values || '[]'
        );

        new Chart(activityCanvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Pengajuan',
                    data: values,
                    backgroundColor: '#0759c7',
                    borderRadius: 7,
                    maxBarThickness: 28
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#697386',
                            font: {
                                size: 9
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#697386',
                            font: {
                                size: 9
                            }
                        },
                        grid: {
                            color: '#e8edf7'
                        }
                    }
                }
            }
        });
    }

    
    // GRAFIK DONUT STATUS PENGAJUAN DAN PENGEMBALIAN

    const statusCanvas = document.getElementById('adminStatusChart');

    if (statusCanvas && typeof Chart !== 'undefined') {

        const pending = Number(statusCanvas.dataset.pending || 0);
        const approved = Number(statusCanvas.dataset.approved || 0);
        const rejected = Number(statusCanvas.dataset.rejected || 0);
        const cancelled = Number(statusCanvas.dataset.cancelled || 0);

        const returnSubmitted = Number(
            statusCanvas.dataset.returnSubmitted || 0
        );

        const returnVerified = Number(
            statusCanvas.dataset.returnVerified || 0
        );

        const returnFollowup = Number(
            statusCanvas.dataset.returnFollowup || 0
        );

        new Chart(statusCanvas, {
            type: 'doughnut',

            data: {
                labels: [
                    'Menunggu',
                    'Disetujui',
                    'Ditolak',
                    'Dibatalkan',
                    'Menunggu Verifikasi',
                    'Pengembalian Selesai',
                    'Perlu Tindak Lanjut'
                ],

                datasets: [{
                    data: [
                        pending,
                        approved,
                        rejected,
                        cancelled,
                        returnSubmitted,
                        returnVerified,
                        returnFollowup
                    ],

                    backgroundColor: [
                        '#5B91FF',
                        '#0759C7',
                        '#C9232B',
                        '#AAB3C5',
                        '#F4A340',
                        '#20A477',
                        '#8B6CCF'
                    ],

                    borderWidth: 0,
                    hoverOffset: 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                cutout: '75%',

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        enabled: true,
                        position: 'nearest',
                        yAlign: 'center',
                        xAlign: 'left',

                        displayColors: true,

                        padding: 10,
                        boxPadding: 5,

                        titleFont: {
                            size: 12,
                            weight: 'bold'
                        },

                        bodyFont: {
                            size: 11
                        },

                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.raw;
                            }
                        }
                    }
                }
            }
        });
    }

});
