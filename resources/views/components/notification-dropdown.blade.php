
<style>
.notification-wrapper {
    position: relative;
    display: inline-flex;
    align-items: center;
}

.notification {
    position: relative;
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    border-radius: 50%;
    background: transparent;
    color: #344054;
    cursor: pointer;
}

.notification:hover {
    background: #f1f5f9;
}

.notification svg {
    width: 22px;
    height: 22px;
}

.notification-count {
    position: absolute;
    top: 2px;
    right: 1px;
    min-width: 17px;
    height: 17px;
    padding: 0 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #fff;
    border-radius: 20px;
    background: #e5484d;
    color: #fff;
    font-size: 9px;
    font-weight: 700;
}

.notification-panel {
    position: absolute;
    top: calc(100% + 12px);
    right: 0;
    width: 365px;
    max-width: calc(100vw - 24px);
    max-height: 460px;
    display: none;
    flex-direction: column;
    overflow: hidden;
    background: #fff;
    border: 1px solid #e9edf3;
    border-radius: 14px;
    box-shadow: 0 12px 35px rgba(16, 24, 40, .13);
    z-index: 999999;
}

.notification-panel.show {
    display: flex !important;
}

.notification-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 17px 18px;
    border-bottom: 1px solid #edf0f4;
}

.notification-header h3 {
    margin: 0;
    color: #1e293b;
    font-size: 15px;
}

.notification-header small {
    display: block;
    margin-top: 4px;
    color: #98a2b3;
    font-size: 11px;
}

.mark-all-read {
    padding: 7px 10px;
    border: none;
    border-radius: 6px;
    background: #eef5ff;
    color: #1767bd;
    font-size: 11px;
    cursor: pointer;
}

.notification-list {
    overflow-y: auto;
    max-height: 340px;
}

.notification-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 17px;
    border-bottom: 1px solid #f0f2f5;
    text-decoration: none;
    color: inherit;
}

.notification-item:hover {
    background: #f8faff;
}

.notification-item.unread {
    background: #f2f7ff;
}

.notification-item-icon {
    width: 37px;
    height: 37px;
    min-width: 37px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
}

.notification-item-icon svg {
    width: 18px;
    height: 18px;
    fill: none;
    stroke: currentColor;
    stroke-width: 1.8;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.blue-notif {
    color: #1767bd;
    background: #e8f1ff;
}

.green-notif {
    color: #15945b;
    background: #e7f8ef;
}

.orange-notif {
    color: #d88716;
    background: #fff4df;
}

.red-notif {
    color: #d94343;
    background: #ffeded;
}

.notification-item-content {
    flex: 1;
    min-width: 0;
}

.notification-item-content strong {
    display: block;
    margin-bottom: 5px;
    color: #26364b;
    font-size: 12px;
}

.notification-item-content p {
    margin: 0;
    color: #697586;
    font-size: 11px;
    line-height: 1.55;
}

.notification-item-content small {
    display: block;
    margin-top: 7px;
    color: #a0a9b7;
    font-size: 10px;
}

.notification-unread-dot {
    width: 8px;
    height: 8px;
    min-width: 8px;
    margin-top: 5px;
    border-radius: 50%;
    background: #2878d0;
}

.notification-empty {
    padding: 35px 15px;
    color: #98a2b3;
    text-align: center;
    font-size: 12px;
}

@media (max-width: 480px) {
    .notification-panel {
        position: fixed;
        top: 72px;
        right: 12px;
        width: calc(100vw - 24px);
        max-height: 75vh;
    }
}
</style>

@php
    $notificationUser = auth()->user();

    $unreadCount = $notificationUser
        ? $notificationUser->unreadNotifications()->count()
        : 0;

    $latestNotifications = $notificationUser
        ? $notificationUser->notifications()->latest()->take(7)->get()
        : collect();
@endphp

<div class="notification-wrapper" id="notificationWrapper">

    <button
        type="button"
        class="notification"
        id="notificationButton"
        aria-label="Notifikasi"
        aria-expanded="false"
    >
        <svg viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="1.7"
             stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
            <path d="M10 21h4"/>
        </svg>

        @if($unreadCount > 0)
            <span class="notification-count">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    <div
        class="notification-panel"
        id="notificationPanel"
        aria-hidden="true"
    >
        <div class="notification-header">
            <div>
                <h3>Notifikasi</h3>
                <small>{{ $unreadCount }} belum dibaca</small>
            </div>

            @if($unreadCount > 0)
                <form action="{{ route('notifications.read-all') }}"
                      method="POST">
                    @csrf
                    <button type="submit" class="mark-all-read">
                        Tandai dibaca
                    </button>
                </form>
            @endif
        </div>

        <div class="notification-list">
            @forelse($latestNotifications as $notification)

                @php
                    $data = $notification->data ?? [];
                    $color = $data['color'] ?? 'blue';
                    $icon = $data['icon'] ?? 'bell';
                @endphp

                <a
                    href="{{ route('notifications.open', $notification->id) }}"
                    class="notification-item {{ $notification->read_at ? '' : 'unread' }}"
                >
                    <div class="notification-item-icon {{ $color }}-notif">

                        @if($icon === 'check-circle')
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="m8 12 3 3 5-6"/>
                            </svg>

                        @elseif($icon === 'x-circle')
                            <svg viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="m9 9 6 6m0-6-6 6"/>
                            </svg>

                        @elseif($icon === 'clipboard-check')
                            <svg viewBox="0 0 24 24">
                                <rect x="5" y="4" width="14" height="17" rx="2"/>
                                <path d="M9 4V2h6v2m-7 11 2 2 5-5"/>
                            </svg>

                        @else
                            <svg viewBox="0 0 24 24">
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                                <path d="M10 21h4"/>
                            </svg>
                        @endif

                    </div>

                    <div class="notification-item-content">
                        <strong>
                            {{ $data['title'] ?? 'Pemberitahuan RUKA' }}
                        </strong>

                        <p>{{ $data['message'] ?? '' }}</p>

                        <small>
                            {{ $notification->created_at->diffForHumans() }}
                        </small>
                    </div>

                    @if(!$notification->read_at)
                        <span class="notification-unread-dot"></span>
                    @endif
                </a>

            @empty
                <div class="notification-empty">
                    Belum ada notifikasi.
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>

document.addEventListener('click', function (event) {
    const button = event.target.closest('#notificationButton');
    const wrapper = document.getElementById('notificationWrapper');
    const panel = document.getElementById('notificationPanel');

    if (!wrapper || !panel) return;

    if (button) {
        event.preventDefault();
        event.stopPropagation();

        const isOpen = panel.classList.contains('show');

        panel.classList.toggle('show', !isOpen);
        button.setAttribute('aria-expanded', String(!isOpen));
        panel.setAttribute('aria-hidden', String(isOpen));

        return;
    }

    if (!wrapper.contains(event.target)) {
        panel.classList.remove('show');

        const notificationButton =
            document.getElementById('notificationButton');

        if (notificationButton) {
            notificationButton.setAttribute('aria-expanded', 'false');
        }

        panel.setAttribute('aria-hidden', 'true');
    }
});

document.addEventListener('keydown', function (event) {
    if (event.key !== 'Escape') return;

    const panel = document.getElementById('notificationPanel');
    const button = document.getElementById('notificationButton');

    if (!panel || !button) return;

    panel.classList.remove('show');
    button.setAttribute('aria-expanded', 'false');
    panel.setAttribute('aria-hidden', 'true');
});
</script>