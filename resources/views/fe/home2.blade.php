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
<link rel="stylesheet" href="{{ asset('assets-fe/figma-home/home.css') }}"><link rel="stylesheet" href="{{ asset('assets-fe/figma-home/frontend.css') }}"></head>

<body class="ph-page ph-legacy">
    <!-- ============================================== -->
    <!-- 1. CONTAINER HEADER (FIXED) -->
    <!-- ============================================== -->
    @include('fe.parts.home-figma-header')

    <!-- ============================================== -->
    <!-- CONTAINER UTAMA KONTEN -->
    <!-- ============================================== -->
    <main class="main-content">
        @yield('content')
        @include('fe.parts.accessibility-toolbar')
    </main>

    @include('fe.parts.home-figma-footer')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('custome-scripts')

    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/69dc9b6fd99cf01c408cdb48/1jm2rubm6';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->
@include('fe.parts.home-figma-dialogs')<script src="{{ asset('assets-fe/figma-home/home.js') }}" defer></script><script src="{{ asset('assets-fe/figma-home/frontend.js') }}" defer></script></body>

</html>
