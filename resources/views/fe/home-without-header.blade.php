
<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('fe.parts.css2')
    @yield('custom-css')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar/index.global.min.js'></script>

<link rel="stylesheet" href="{{ asset('assets-fe/figma-home/home.css') }}"><link rel="stylesheet" href="{{ asset('assets-fe/figma-home/frontend.css') }}"></head>

<body class="ph-page ph-legacy">
    <!-- ============================================== -->
    <!-- 1. CONTAINER HEADER (FIXED) -->
    <!-- ============================================== -->
    {{-- @include('fe.parts.home-figma-header') --}}

    <!-- ============================================== -->
    <!-- CONTAINER UTAMA KONTEN -->
    <!-- ============================================== -->
    <main> 
        @yield('content')
    </main>
    
    @include('fe.parts.home-figma-footer')

    @stack('custome-scripts')


@include('fe.parts.home-figma-dialogs')<script src="{{ asset('assets-fe/figma-home/home.js') }}" defer></script><script src="{{ asset('assets-fe/figma-home/frontend.js') }}" defer></script></body>

</html>