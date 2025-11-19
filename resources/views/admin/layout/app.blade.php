<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>

    <!-- Styles -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('css/templatemo-kind-heart-charity.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Sidebar scrollbar hidden -->
    <style>
        aside::-webkit-scrollbar {
            display: none;
        }
        aside {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .dropdown-menu {
    display: none;
}
.dropdown:hover .dropdown-menu {
    display: block;
}

    </style>
</head>
<body>

    {{-- Header dan Sidebar --}}
    @include('admin.layout.header')
    @include('admin.layout.sidebar')

    {{-- Main Content --}}
    <main class="main-content" style="margin-left: 250px; padding: 20px;">
        @yield('content')
    </main>

   <!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts') {{-- Tambahkan baris ini --}}


</body>
</html>
