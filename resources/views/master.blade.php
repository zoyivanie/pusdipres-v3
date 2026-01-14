<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<!-- BEGIN: Head-->

<head>

    @include('include.meta')
    <title> {{ env('APP_NAME') }} | {{ menuActive() ? menuActive()->name : '' }} @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @include('include.css')

    @yield('custom-css')
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->


<body class="vertical-layout vertical-menu-modern  navbar-floating footer-static  " data-open="click"
    data-menu="vertical-menu-modern" data-col="">

    <!-- BEGIN: Header-->

    @include('include.navbar')
    <!-- BEGIN: Main Menu-->
    @include('include.sidebar')
    <!-- END: Main Menu-->

    <!-- BEGIN: Content-->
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
    <!-- END: Content-->

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    @include('include.footer')
    @include('include.script')
    @yield('custom-js')
   
</body>
<!-- END: Body-->

</html>
