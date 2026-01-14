
<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('fe.parts.css')
    @yield('custom-css')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar/index.global.min.js'></script>
    <!-- Memuat Tailwind CSS untuk styling responsif -->
    <script src="https://cdn.tailwindcss.com"></script>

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
    </main>
    
    {{-- @include('fe.parts.footer') --}}

    @stack('custome-scripts')
    @yield('custom-js')


</body>

</html>