<nav
    class="header-navbar navbar navbar-expand-lg align-items-center floating-nav navbar-light navbar-shadow container-xxl">
    <div class="navbar-container d-flex content">
        <div class="bookmark-wrapper d-flex align-items-center">
            <ul class="nav navbar-nav d-xl-none">
                <li class="nav-item"><a class="nav-link menu-toggle" href="#"><i class="ficon"
                            data-feather="menu"></i></a></li>
            </ul>
            <nav aria-label="breadcrumb" class="d-xs-none">
                <ol class="breadcrumb ms-1">
                   
                    @yield('breadcrumb')
                    @if (!empty(menuActive()))
                        @if (menuActive()->parent != null)
                            <li class="breadcrumb-item"><a href="javascript:void(0)"
                                    class="fw-bold">{{ menuActive()->parent->name }}</a></li>
                        @endif
                        <li class="breadcrumb-item active" class="fw-bold" aria-current="page">
                            {{ menuActive() != null ? menuActive()->name : '-' }}</li>
                    @endif

                </ol>
            </nav>
        </div>
        <ul class="nav navbar-nav align-items-center ms-auto">
            {{-- <li class="nav-item dropdown dropdown-notification me-25"><a class="nav-link" href="#"
                    data-bs-toggle="dropdown"><i class="ficon" data-feather="bell"></i><span
                        class="badge rounded-pill bg-danger badge-up">{{ getTotalNotif() }}</span></a>
                <ul class="dropdown-menu dropdown-menu-media dropdown-menu-end">
                    <li class="dropdown-menu-header">
                        <div class="dropdown-header d-flex">
                            <h4 class="notification-title mb-0 me-auto">Notifikasi</h4>
                            <div class="badge rounded-pill badge-light-primary">{{ getTotalNotif() }} New</div>
                        </div>
                    </li>
                    <li class="scrollable-container media-list">
                        {{ getNotif() }}
                    </li>
                    <li class="dropdown-menu-footer"><a class="btn btn-primary w-100"
                            href="{{ route('notification.readAll') }}">Read all
                            notifications</a></li>
                </ul>
            </li> --}}
            @include('include.partial._user_menu')
        </ul>
    </div>
</nav>
