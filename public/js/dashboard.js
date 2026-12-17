
document.addEventListener('DOMContentLoaded', function () {

    // =================================
    // PENCARIAN DAFTAR RUANGAN
    // =================================

    const roomSearch = document.getElementById('roomSearch');
    const roomCards = document.querySelectorAll('.room-list-card');
    const roomEmpty = document.getElementById('roomEmpty');

    if (roomSearch && roomEmpty) {
        roomSearch.addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            let visibleCount = 0;

            roomCards.forEach(card => {
                const name = card.dataset.name || '';
                const isMatch = name.includes(keyword);

                card.style.display = isMatch ? '' : 'none';

                if (isMatch) visibleCount++;
            });

            roomEmpty.hidden = visibleCount !== 0;
        });
    }

    
    // =================================
    // DROPDOWN NOTIFIKASI & PROFILE
    // =================================

    const notificationWrapper = document.getElementById('notificationWrapper');
    const notificationButton = document.getElementById('notificationButton');
    const notificationPanel = document.getElementById('notificationPanel');

    const profileWrapper = document.querySelector('.profile-wrapper');
    const profileButton = document.getElementById('profileButton');
    const profilePanel = document.getElementById('profilePanel');

    // Tutup dropdown notifikasi
    function closeNotification() {
        if (!notificationPanel) return;

        notificationPanel.classList.remove('show');
        notificationPanel.setAttribute('aria-hidden', 'true');

        if (notificationButton) {
            notificationButton.setAttribute('aria-expanded', 'false');
        }
    }

    // Tutup dropdown profile
    function closeProfile() {
        if (!profilePanel) return;

        profilePanel.classList.remove('show');

        if (profileButton) {
            profileButton.setAttribute('aria-expanded', 'false');
        }
    }

    // Dropdown profile
    if (profileButton && profilePanel) {

        profileButton.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            const isOpen = profilePanel.classList.contains('show');

            closeNotification();

            if (isOpen) {
                closeProfile();
            } else {
                profilePanel.classList.add('show');
                profileButton.setAttribute('aria-expanded', 'true');
            }
        });
    }

    // Klik di luar dropdown
    document.addEventListener('click', function (event) {

        const clickedProfile =
            profileWrapper && profileWrapper.contains(event.target);

        const clickedNotification =
            notificationWrapper && notificationWrapper.contains(event.target);

        if (!clickedProfile) {
            closeProfile();
        }

        if (!clickedNotification) {
            closeNotification();
        }
    });

    // Tombol Escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeProfile();
            closeNotification();
        }
    });


    // =================================
    // MODAL PENGATURAN AKUN
    // =================================

    const accountModal = document.getElementById('accountModal');
    const openAccountSettings = document.getElementById('openAccountSettings');
    const closeAccountModal = document.getElementById('closeAccountModal');
    const cancelAccountModal = document.getElementById('cancelAccountModal');

    function openModal() {
        if (!accountModal) return;

        accountModal.classList.add('show');
        closeProfile();

        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        if (!accountModal) return;

        accountModal.classList.remove('show');
        document.body.style.overflow = '';
    }

    if (openAccountSettings) {
        openAccountSettings.addEventListener('click', openModal);
    }

    if (closeAccountModal) {
        closeAccountModal.addEventListener('click', closeModal);
    }

    if (cancelAccountModal) {
        cancelAccountModal.addEventListener('click', closeModal);
    }

    if (accountModal) {
        accountModal.addEventListener('click', function (event) {
            if (event.target === accountModal) {
                closeModal();
            }
        });
    }
    
    openAccountSettings.addEventListener('click', openModal);
    closeAccountModal.addEventListener('click', closeModal);
    cancelAccountModal.addEventListener('click', closeModal);

    accountModal.addEventListener('click', function (event) {
        if (event.target === accountModal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal();
            notificationPanel.classList.remove('show');
            profilePanel.classList.remove('show');
        }
    });


    // =================================
    // SEARCH JADWAL
    // =================================
 
    const searchInput = document.getElementById('dashboardSearch');
    const clearSearch = document.getElementById('clearSearch');
    const scheduleTable = document.querySelector('.schedule-card tbody');

    if (searchInput && clearSearch && scheduleTable) {

        const rows = Array.from(scheduleTable.querySelectorAll('tr'));

        const emptyRow = document.createElement('tr');
        emptyRow.innerHTML = `
            <td colspan="4">
                <div class="search-empty">
                    Tidak ada jadwal yang cocok dengan pencarian.
                </div>
            </td>
        `;

        scheduleTable.appendChild(emptyRow);

        const emptyMessage = emptyRow.querySelector('.search-empty');

        function filterSchedule() {
            const keyword = searchInput.value.toLowerCase().trim();

            let visibleRows = 0;

            rows.forEach(row => {
                const rowText = row.textContent.toLowerCase();
                const match = rowText.includes(keyword);

                row.style.display = match ? '' : 'none';

                if (match) visibleRows++;
            });

            emptyMessage.classList.toggle(
                'show',
                visibleRows === 0
            );

            clearSearch.classList.toggle(
                'visible',
                keyword.length > 0
            );
        }

        searchInput.addEventListener('input', filterSchedule);

        clearSearch.addEventListener('click', function () {
            searchInput.value = '';
            filterSchedule();
            searchInput.focus();
        });

        filterSchedule();
    }

});

// =================================
// FAVORITE ROOM BUTTONS
// =================================

const favoriteButtons = document.querySelectorAll('.favorite-button');

favoriteButtons.forEach((button, index) => {

    const storageKey = 'ruka_favorite_' + index;

    // Ambil status favorit yang tersimpan
    const savedFavorite = localStorage.getItem(storageKey);

    if (savedFavorite !== null) {
        button.classList.toggle('active', savedFavorite === 'true');
        button.setAttribute('aria-pressed', savedFavorite);
    }

    button.addEventListener('click', function () {

        const isFavorite = !this.classList.contains('active');

        this.classList.toggle('active', isFavorite);
        this.setAttribute('aria-pressed', String(isFavorite));

        localStorage.setItem(storageKey, String(isFavorite));

        const roomName = this.closest('.room-card')
            .querySelector('h4').textContent;

        this.setAttribute(
            'aria-label',
            isFavorite
                ? 'Hapus ' + roomName + ' dari favorit'
                : 'Tambahkan ' + roomName + ' ke favorit'
        );
    });
});

document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('favoriteDetailModal');
    const closeButton = document.getElementById('closeFavoriteDetail');

    const detailName = document.getElementById('detailRoomName');
    const detailImage = document.getElementById('detailRoomImage');
    const detailBuilding = document.getElementById('detailRoomBuilding');
    const detailFloor = document.getElementById('detailRoomFloor');
    const detailCapacity = document.getElementById('detailRoomCapacity');
    const detailCategory = document.getElementById('detailRoomCategory');

    const facilitiesContainer = document.getElementById('detailRoomFacilities');
    const schedulesContainer = document.getElementById('detailRoomSchedules');
    const scheduleCount = document.getElementById('detailScheduleCount');

    document.querySelectorAll('.open-favorite-detail').forEach(button => {

        button.addEventListener('click', function (event) {
            event.preventDefault();

            detailName.textContent = this.dataset.name;
            detailImage.src = this.dataset.image;
            detailImage.alt = this.dataset.name;

            detailBuilding.textContent = this.dataset.building;
            detailFloor.textContent = 'Lantai ' + this.dataset.floor;
            detailCapacity.textContent = this.dataset.capacity + ' orang';
            detailCategory.textContent = this.dataset.category;

            // FASILITAS
            facilitiesContainer.innerHTML = '';

            let facilities = [];

            try {
                facilities = JSON.parse(this.dataset.facilities || '[]');
            } catch (error) {
                facilities = [];
            }

            if (facilities.length > 0) {
                facilities.forEach(facility => {
                    const item = document.createElement('span');
                    item.textContent = facility;
                    facilitiesContainer.appendChild(item);
                });
            } else {
                facilitiesContainer.textContent = 'Belum ada fasilitas terdaftar.';
            }

            // JADWAL
            // Jadwal akan diisi dari data atribut pada langkah lanjutan.
            schedulesContainer.innerHTML = `
                <p class="favorite-no-schedule">
                    Informasi jadwal belum tersedia.
                </p>
            `;

            scheduleCount.textContent = '0 Jadwal';

            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        });

    });

    function closeModal() {
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }

    closeButton.addEventListener('click', closeModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('show')) {
            closeModal();
        }
    });

});


