<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Koperasi Tunas Inti')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main.container {
            flex: 1;
        }

        .nav-link:hover {
            color: #28a745 !important;
        }

        /* ✅ Header tabel */
        thead.custom-header th {
            background-color: #a8d5ba !important;
            color: #1b3e2b !important;
            border: 1px solid #dee2e6;
            padding: 10px;
        }
        .dropdown-menu .dropdown-item:hover,
.dropdown-menu .dropdown-item:focus {
    background-color: #a8d5ba !important; /* Hijau soft */
    color: #1b3e2b !important; /* Teks hijau gelap */
}


        .dropdown-toggle img {
            object-fit: cover;
            width: 32px;
            height: 32px;
        }

        .alert-auto-dismiss {
            transition: opacity 0.5s ease-out;
        }
    </style>
</head>
<body>

    <!-- Header -->
    @include('user.layouts.header')

    <!-- Konten --><main class="container">

        {{-- Konten dari halaman --}}
        @yield('content')
    </main>

    <!-- Footer -->
    @include('user.layouts.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Optional: auto dismiss alert setelah 3 detik
        setTimeout(() => {
            const alert = document.querySelector('.alert-auto-dismiss');
            if (alert) {
                alert.classList.remove('show');
                alert.classList.add('hide');
            }
        }, 3000);
    </script>

    @yield('scripts')
    @stack('scripts')
</body>
</html>
