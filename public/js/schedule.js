
document.addEventListener('DOMContentLoaded', function () {
    const timeZone = 'Asia/Jakarta';

    const roomSelect = document.getElementById('roomSelect');
    const monthSelect = document.getElementById('monthSelect');
    const todayButton = document.getElementById('todayButton');
    const todayLabel = document.getElementById('todayLabel');
    const updateTime = document.getElementById('updateTime');
    const refreshButton = document.getElementById('refreshButton');

    const weeklyGrid = document.getElementById('weeklyGrid');
    const weeklyView = document.getElementById('weeklyView');
    const dailyView = document.getElementById('dailyView');
    const previousPeriod = document.getElementById('previousPeriod');
    const nextPeriod = document.getElementById('nextPeriod');

    function todayWIB() {
        const parts = new Intl.DateTimeFormat('en-CA', {
            timeZone,
            year: 'numeric',
            month: '2-digit',
            day: '2-digit'
        }).formatToParts(new Date());

        const value = {};
        parts.forEach(part => value[part.type] = part.value);

        return `${value.year}-${value.month}-${value.day}`;
    }

    function currentParams() {
        return new URLSearchParams(window.location.search);
    }

    function selectedDate() {
        const params = currentParams();

        return params.get('date')
            || `${params.get('month') || todayWIB().slice(0, 7)}-01`;
    }

    function selectedMonth() {
        const params = currentParams();

        return params.get('month') || selectedDate().slice(0, 7);
    }

    function dateString(year, month, day) {
        return `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    }

    function parseLocalDate(value) {
        const [year, month, day] = value.split('-').map(Number);

        return new Date(year, month - 1, day, 12, 0, 0);
    }

    function formatDate(date) {
        return dateString(
            date.getFullYear(),
            date.getMonth() + 1,
            date.getDate()
        );
    }

    function navigate(params) {
        const url = new URL(window.location.href);

        Object.entries(params).forEach(([key, value]) => {
            if (value === null || value === undefined || value === '') {
                url.searchParams.delete(key);
            } else {
                url.searchParams.set(key, value);
            }
        });

        window.location.assign(url.toString());
    }

    function updateMonthControl() {
        if (monthSelect) {
            monthSelect.value = selectedMonth();
        }
    }

    // PILIH BULAN
    monthSelect?.addEventListener('change', function () {
        if (!this.value) return;

        navigate({
            month: this.value,
            date: `${this.value}-01`
        });
    });

    // PILIH RUANGAN
    roomSelect?.addEventListener('change', function () {
        navigate({
            room: this.value,
            floor: null
        });
    });

    // FILTER LANTAI
    const floorButtons = Array.from(
        document.querySelectorAll('.floor-button')
    );

    const roomOptions = roomSelect
        ? Array.from(roomSelect.options).filter(option => option.value)
        : [];

    function applyFloorFilter(floor) {
        floorButtons.forEach(button => {
            button.classList.toggle(
                'active',
                button.dataset.floor === String(floor)
            );
        });

        roomOptions.forEach(option => {
            const isVisible =
                floor === 'all' ||
                option.dataset.floor === String(floor);

            option.hidden = !isVisible;
            option.disabled = !isVisible;
        });

        const description = document.getElementById('floorDescription');

        if (description) {
            description.textContent = floor === 'all'
                ? 'Menampilkan seluruh ruangan dari semua lantai.'
                : `Menampilkan ruangan yang tersedia di lantai ${floor}.`;
        }
    }

    const currentRoomOption =
        roomSelect?.options[roomSelect.selectedIndex];

    const initialFloor = currentParams().get('floor') || 'all';

    applyFloorFilter(initialFloor);

    floorButtons.forEach(button => {
        button.addEventListener('click', function () {
            const floor = this.dataset.floor || 'all';

            if (floor === 'all') {
                applyFloorFilter('all');
                navigate({ floor: null });
                return;
            }

            const firstRoomOnFloor = roomOptions.find(
                option => option.dataset.floor === floor
            );

            if (!firstRoomOnFloor) {
                applyFloorFilter(floor);
                return;
            }

            applyFloorFilter(floor);

            navigate({
                room: firstRoomOnFloor.value,
                floor: floor
            });
        });
    });

    // TOMBOL HARI INI
    todayButton?.addEventListener('click', function () {
        const today = todayWIB();

        navigate({
            month: today.slice(0, 7),
            date: today
        });
    });

    function updateTodayLabel() {
        if (!todayLabel) return;

        const formatted = new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'short',
            timeZone
        }).format(new Date());

        todayLabel.textContent = `Hari Ini, ${formatted}`;
    }

    // UPDATE TERKINI
    function updateLatestTime() {
        if (!updateTime) return;

        const formatted = new Intl.DateTimeFormat('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hourCycle: 'h23',
            timeZone
        }).format(new Date());

        updateTime.textContent =
            `${formatted.replace(/\./g, ':')} WIB`;
    }

    // REFRESH
    refreshButton?.addEventListener('click', function () {
        window.location.reload();
    });

    // NAVIGASI MINGGU
    function moveWeek(direction) {
        const month = selectedMonth();

        const [year, monthNumber] = month.split('-').map(Number);

        const firstDay = new Date(
            year,
            monthNumber - 1,
            1,
            12
        );

        const lastDay = new Date(
            year,
            monthNumber,
            0,
            12
        );

        const visibleDays = Array.from(
            document.querySelectorAll('.calendar-day[data-date]')
        );

        const firstVisible = visibleDays.length
            ? parseLocalDate(visibleDays[0].dataset.date)
            : parseLocalDate(selectedDate());

        const lastVisible = visibleDays.length
            ? parseLocalDate(
                visibleDays[visibleDays.length - 1].dataset.date
            )
            : parseLocalDate(selectedDate());

        const target = new Date(
            direction > 0 ? lastVisible : firstVisible
        );

        target.setDate(
            target.getDate() + (direction > 0 ? 1 : -1)
        );

        if (target < firstDay) {
            target.setTime(firstDay.getTime());
        }

        if (target > lastDay) {
            target.setTime(lastDay.getTime());
        }

        navigate({
            month: month,
            date: formatDate(target)
        });
    }

    previousPeriod?.addEventListener('click', function () {
        moveWeek(-1);
    });

    nextPeriod?.addEventListener('click', function () {
        moveWeek(1);
    });

    // KLIK TANGGAL KALENDER
    document.querySelectorAll('.calendar-day[data-date]')
        .forEach(day => {
            day.addEventListener('click', function () {
                const date = this.dataset.date;

                if (!date) return;

                navigate({
                    month: date.slice(0, 7),
                    date: date
                });
            });
        });

    // MODE MINGGUAN DAN HARIAN
    function setCalendarMode(mode) {
        weeklyView?.classList.toggle(
            'active',
            mode === 'weekly'
        );

        dailyView?.classList.toggle(
            'active',
            mode === 'daily'
        );

        weeklyGrid?.classList.toggle(
            'daily-mode',
            mode === 'daily'
        );

        const chosen = selectedDate();

        document.querySelectorAll('.calendar-day')
            .forEach(day => {
                day.classList.toggle(
                    'selected-day',
                    day.dataset.date === chosen
                );
            });

        document.querySelectorAll('.calendar-cell')
            .forEach(cell => {
                cell.classList.toggle(
                    'selected-cell',
                    cell.dataset.date === chosen
                );
            });

        const selectedHeader = document.querySelector(
            `.calendar-day[data-date="${chosen}"]`
        );

        const selectedColumn = selectedHeader
            ? Array.from(
                selectedHeader.parentElement.children
            ).indexOf(selectedHeader) + 1
            : -1;

        document.querySelectorAll('.booking-card')
            .forEach(card => {
                const column = Number(card.dataset.column);

                card.style.display =
                    mode === 'daily' && column !== selectedColumn
                        ? 'none'
                        : '';
            });
    }

    weeklyView?.addEventListener('click', function () {
        setCalendarMode('weekly');
    });

    dailyView?.addEventListener('click', function () {
        setCalendarMode('daily');
    });

    // MODAL
    function openModal(id) {
        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        const modal = document.getElementById(id);

        if (!modal) return;

        modal.classList.remove('show');

        if (!document.querySelector('.schedule-modal.show')) {
            document.body.style.overflow = '';
        }
    }

    // FORM PEMINJAMAN
    function fillBookingForm(
        date,
        start = '09:00',
        end = '11:00'
    ) {
        const roomField = document.getElementById('formRoomId');
        const dateField = document.getElementById('formDate');
        const startField = document.getElementById('formStart');
        const endField = document.getElementById('formEnd');

        if (roomField && roomSelect) {
            roomField.value = roomSelect.value;
        }

        if (dateField) dateField.value = date;
        if (startField) startField.value = start;
        if (endField) endField.value = end;
    }

    // KLIK SLOT KALENDER
    document.querySelectorAll('.calendar-cell[data-date]')
        .forEach(cell => {
            cell.addEventListener('click', function () {
                const date = this.dataset.date;
                const hour = Number(this.dataset.hour);

                if (!date || Number.isNaN(hour)) return;

                const start =
                    `${String(hour).padStart(2, '0')}:00`;

                const end =
                    `${String(hour + 1).padStart(2, '0')}:00`;

                fillBookingForm(date, start, end);

                openModal('bookingModal');
            });
        });

    // DETAIL KEGIATAN
    document.querySelectorAll('.detail-booking')
        .forEach(button => {
            button.addEventListener('click', function () {
                const fields = {
                    detailTitle: this.dataset.title,
                    detailOrganization:
                        this.dataset.organization || '-',
                    detailDate: this.dataset.date,
                    detailTime: this.dataset.time,
                    detailStatus: this.dataset.status
                };

                Object.entries(fields).forEach(([id, value]) => {
                    const element = document.getElementById(id);

                    if (element) {
                        element.textContent = value || '-';
                    }
                });

                openModal('detailModal');
            });
        });

    // AJUKAN PEMINJAMAN
    document.getElementById('openBooking')
        ?.addEventListener('click', function () {
            fillBookingForm(selectedDate());
            openModal('bookingModal');
        });

    // DETAIL RUANGAN
    document.getElementById('openRoomDetail')
        ?.addEventListener('click', function () {
            openModal('roomDetailModal');
        });

    // TUTUP MODAL
    document.querySelectorAll('.modal-close[data-close]')
        .forEach(button => {
            button.addEventListener('click', function () {
                closeModal(this.dataset.close);
            });
        });

    document.querySelectorAll('.schedule-modal')
        .forEach(modal => {
            modal.addEventListener('click', function (event) {
                if (event.target === this) {
                    closeModal(this.id);
                }
            });
        });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.schedule-modal.show')
                .forEach(modal => {
                    closeModal(modal.id);
                });
        }
    });

    // BATAS NAVIGASI BULAN
    updateMonthControl();

    const monthParts = selectedMonth().split('-').map(Number);

    const monthFirst = dateString(
        monthParts[0],
        monthParts[1],
        1
    );

    const monthLastDate = new Date(
        monthParts[0],
        monthParts[1],
        0,
        12
    );

    const monthLast = formatDate(monthLastDate);

    const visibleHeaders = Array.from(
        document.querySelectorAll('.calendar-day[data-date]')
    );

    const firstVisibleDate =
        visibleHeaders[0]?.dataset.date || selectedDate();

    const lastVisibleDate =
        visibleHeaders[visibleHeaders.length - 1]?.dataset.date
        || selectedDate();

    if (previousPeriod) {
        previousPeriod.disabled = firstVisibleDate <= monthFirst;
    }

    if (nextPeriod) {
        nextPeriod.disabled = lastVisibleDate >= monthLast;
    }

    // INISIALISASI
    updateTodayLabel();
    updateLatestTime();

    window.setInterval(updateLatestTime, 60000);

    setCalendarMode('weekly');
});
