<!DOCTYPE html>
<html dir="ltr" lang="en-US">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('fe.parts.css2')
    @yield('custom-css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar/index.global.min.js'></script>

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-8RES5HEB54"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'G-8RES5HEB54');
    </script>
</head>

<body>
    <!-- ============================================== -->
    <!-- 1. CONTAINER HEADER (FIXED) -->
    <!-- ============================================== -->
    @include('fe.parts.header')

    <!-- ============================================== -->
    <!-- CONTAINER UTAMA KONTEN -->
    <!-- ============================================== -->
    <main class="main-content">
        @yield('content')
        @include('fe.parts.accessibility-toolbar')
    </main>

    @include('fe.parts.footer')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('custome-scripts')


</body>

</html>
