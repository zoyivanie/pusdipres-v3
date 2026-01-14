<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>
    @include('include.meta')
    <title> {{ env('APP_NAME') }} @yield('title')</title>
    <link rel="apple-touch-icon" href="{{ asset('assets') }}/app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('logo/logo-rsea.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600"
        rel="stylesheet">

    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/forms/select/select2.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/pickers/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/css/plugins/forms/form-validation.css">

    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/tables/datatable/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/tables/datatable/responsive.bootstrap5.min.css">

    <!-- END: Vendor CSS-->
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/vendors/css/extensions/toastr.min.css">

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/css/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/css/themes/bordered-layout.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/app-assets/css/themes/semi-dark-layout.css">

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets') }}/app-assets/css/core/menu/menu-types/horizontal-menu.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />

    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets') }}/assets/css/style.css">
    <style>
        @media (min-width: 1200px) {
            .min-width-100-xl {
                min-width: 100%;
            }
        }

        .horizontal-layout.navbar-floating:not(.blank-page) .app-content {
            padding: calc(2rem + 4rem* 2 + 1.3rem) 2rem 0 2rem;
        }
    </style>
    <!-- END: Custom CSS-->
    @yield('custom-css')
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="horizontal-layout horizontal-menu  navbar-floating footer-static  " data-open="hover"
    data-menu="horizontal-menu" data-col="">

    <!-- BEGIN: Header-->
    <nav class="header-navbar navbar-expand-lg navbar navbar-fixed align-items-center border-bottom">
        <div class="container-xxl p-0">
            <div class="navbar-header d-xl-block d-none">
                <ul class="nav navbar-nav">
                    <li class="nav-item">
                        <a class="navbar-brand" href="javascript:void(0)">
                            <span class="brand-logo">
                                <img src="{{ asset('logo/logo-rsea.png') }}" style="max-width: 120px !important"
                                    alt="">
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="navbar-container d-flex content p-xxl-0">
                <div class="bookmark-wrapper d-flex align-items-center">
                    <ul class="nav navbar-nav d-xl-none">
                        <li class="nav-item"><a class="nav-link menu-toggle" href="#"><i class="ficon"
                                    data-feather="menu"></i></a></li>
                    </ul>
                </div>
                <ul class="nav navbar-nav align-items-center ms-auto">
                    <li class="nav-item dropdown dropdown-notification me-25"><a class="nav-link" href="#"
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
                    </li>
                    @include('include.partial._user_menu')
                </ul>
            </div>
        </div>
    </nav>
    <!-- END: Header-->

    <!-- BEGIN: Main Menu-->
    <div class="horizontal-menu-wrapper">
        <div class="header-navbar navbar-expand-sm navbar navbar-horizontal floating-nav navbar-light navbar-shadow menu-border mt-xl-0 min-width-100-xl"
            role="navigation" data-menu="menu-wrapper" data-menu-type="floating-nav">
            <div class="navbar-header">
                <ul class="nav navbar-nav flex-row">
                    <li class="nav-item me-auto">
                        <a class="navbar-brand" href="javascript:void(0)">
                            <span class="brand-logo">
                                <img src="{{ asset('logo/logo-rsea.png') }}" style="max-width: 80px !important"
                                    alt="">
                            </span>
                        </a>
                    </li>
                    <li class="nav-item nav-toggle"><a class="nav-link modern-nav-toggle pe-0"
                            data-bs-toggle="collapse"><i
                                class="d-block d-xl-none text-primary toggle-icon font-medium-4"
                                data-feather="x"></i></a></li>
                </ul>
            </div>
            <div class="shadow-bottom"></div>
            <!-- Horizontal menu content-->
            <div class="navbar-container main-menu-content my-xl-0" data-menu="menu-container">
                <div class="container-xxl p-0">
                    <!-- include {{ asset('assets') }}/includes/mixins-->
                    <ul class="nav navbar-nav" id="main-menu-navigation" data-menu="menu-navigation">
                        @foreach (appMenu() as $item)
                            @if (count($item->children) > 0)
                                <li
                                    class="nav-item has-sub {{ Request::is($item->url . '*') ? 'sidebar-group-active open' : '' }}">
                                    <a class="d-flex align-items-center" href="#"><i
                                            data-feather="{{ $item->icon }}"></i><span
                                            class="menu-title text-truncate"
                                            data-i18n="Dashboards">{{ $item->name }}</span></a>
                                    <ul class="menu-content">
                                        @foreach ($item->childrenWithMenuRole as $child)
                                            <?php try { ?>
                                            <li class="{{ Request::is($child->url . '*') ? 'active' : '' }}"><a
                                                    class="d-flex align-items-center"
                                                    href="{{ route($child->route_name) }}"><i
                                                        data-feather="circle"></i><span
                                                        class="menu-item text-truncate"
                                                        data-i18n="Analytics">{{ $child->name }}</span></a>
                                            </li>
                                            <?php } catch (\Exception $e) { ?>
                                            <li class="{{ Request::is($child->url . '*') ? 'active' : '' }}"><a
                                                    class="d-flex align-items-center" href=""><i
                                                        data-feather="circle"></i><span
                                                        class="menu-item text-truncate"
                                                        data-i18n="Analytics">{{ $child->name }}</span></a>
                                            </li>
                                            <?php } ?>
                                        @endforeach
                                    </ul>
                                </li>
                            @else
                                @if (!empty($item->route_name))
                                    <li class="nav-item {{ Request::is($item->url . '*') ? 'active' : '' }}"><a
                                            href="{{ route($item->route_name) }}"
                                            class="d-flex align-items-center"><i
                                                data-feather="{{ $item->icon }}"></i><span
                                                class="menu-title text-truncate">{{ $item->name }}</span></a>
                                    </li>
                                @else
                                    <li class="nav-item {{ Request::is($item->url . '*') ? 'active' : '' }}"><a
                                            href="{{ url($item->url) }}" class="d-flex align-items-center"><i
                                                data-feather="{{ $item->icon }}"></i><span
                                                class="menu-title text-truncate">{{ $item->name }}</span></a>
                                    </li>
                                @endif
                            @endif
                        @endforeach
                       

                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- END: Main Menu-->

    <!-- BEGIN: Content-->
    @if (Request::is('dashboard-front'))
        @yield('content')
    @else
        <div class="app-content content ">
            <div class="content-overlay"></div>
            <div class="header-navbar-shadow"></div>
            <div class="content-wrapper container-xxl p-0">
                <div class="content-header row">
                </div>
                <div class="content-body">
                    @yield('content')
                </div>
            </div>
        </div>
    @endif

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <!-- BEGIN: Footer-->
    @include('include.footer')
    <!-- END: Footer-->


    <!-- BEGIN: Vendor JS-->
    <script src="{{ asset('assets') }}/app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="{{ asset('assets') }}/app-assets/vendors/js/pickers/flatpickr/flatpickr.min.js"></script>

    <!-- BEGIN: Page Vendor JS-->
    <script src="{{ asset('assets') }}/app-assets/vendors/js/ui/jquery.sticky.js"></script>
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="{{ asset('assets') }}/app-assets/js/core/app-menu.js"></script>
    <script src="{{ asset('assets') }}/app-assets/js/core/app.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/pickers/flatpickr/flatpickr.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/extensions/sweetalert2.all.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/extensions/toastr.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/forms/select/select2.full.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/extensions/toastr.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/jquery.dataTables.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/dataTables.bootstrap5.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/dataTables.responsive.min.js"></script>
    <script src="{{ asset('assets') }}/app-assets/vendors/js/tables/datatable/responsive.bootstrap5.js"></script>

    <script>
        function pageBlocking() {
            $.blockUI({
                message: '<div class="spinner-border text-white" role="status"></div>',
                css: {
                    backgroundColor: 'transparent',
                    border: '0'
                },
                overlayCSS: {
                    opacity: 0.5
                }
            });
        }
    </script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    @yield('custom-js')
    <!-- END: Page JS-->

    <script>
        $(window).on('load', function() {
            if (feather) {
                feather.replace({
                    width: 14,
                    height: 14
                });
            }
        })
    </script>
</body>
<!-- END: Body-->

</html>
