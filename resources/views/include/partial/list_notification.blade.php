@forelse ($list_notif as $notif)
    {{-- @if ($notif->notification->type == '') --}}
        <a class="d-flex" href="{{ route('notification.readOne', Crypt::encrypt($notif->id)) }}">
            <div class="list-item d-flex align-items-start">
                <div class="me-1">
                    <div class="avatar bg-light-warning">
                        <div class="avatar-content"><i class="avatar-icon" data-feather="alert-triangle"></i></div>
                    </div>
                </div>
                <div class="list-item-body flex-grow-1">
                    <p class="media-heading"><span class="fw-bolder">Reservasi Baru</p><small
                        class="notification-text">{{ $notif->notification->message }}</small>
                </div>
            </div>
        </a>
    {{-- @endif
    @if ($notif->notification->type == 'TREATMENT')
        <a class="d-flex" href="{{ route('notification.readOne', Crypt::encrypt($notif->id)) }}">
            <div class="list-item d-flex align-items-start">
                <div class="me-1">
                    <div class="avatar bg-light-warning">
                        <div class="avatar-content"><i class="avatar-icon" data-feather="alert-triangle"></i></div>
                    </div>
                </div>
                <div class="list-item-body flex-grow-1">
                    <p class="media-heading"><span class="fw-bolder">Jadwal Pengobatan Sebentar Lagi!!!
                    </p>
                    <small class="notification-text">{{ $notif->notification->message }}</small>
                </div>
            </div>
        </a>
    @endif
    @if ($notif->notification->type == 'ARCHIVE')
        <a class="d-flex" href="{{ route('notification.readOne', Crypt::encrypt($notif->id)) }}">
            <div class="list-item d-flex align-items-start">
                <div class="me-1">
                    <div class="avatar bg-light-success">
                        <div class="avatar-content"><i class="avatar-icon" data-feather="check"></i></div>
                    </div>
                </div>
                <div class="list-item-body flex-grow-1">
                    <p class="media-heading"><span class="fw-bolder">Arsip Data!!!
                    </p>
                    <small class="notification-text">{{ $notif->notification->message }}</small>
                </div>
            </div>
        </a>
    @endif --}}
@empty
    <div class="list-item d-flex align-items-center justify-content-center">
        <h6 class="fw-bolder mb-0">Tidak ada notifikasi</h6>
    </div>
@endforelse
