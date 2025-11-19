<header class="bg-white shadow-sm py-3 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Logo -->
        <div class="d-flex align-items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 50px;">
            <h5 class="ms-3 mb-0 fw-bold text-success">Koperasi Tunas Inti</h5>
        </div>

        <!-- Menu dan Notifikasi -->
        <nav class="d-flex align-items-center">
            <!-- Notifikasi -->
            <a href="{{ route('notifikasi-user.index') }}" class="nav-link mx-3 text-dark position-relative">
                Notifikasi
                @if(isset($jumlahNotifikasi) && $jumlahNotifikasi > 0 && !request()->routeIs('notifikasi-user.index'))
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                          style="font-size: 0.75rem; padding: 4px 7px;">
                        {{ $jumlahNotifikasi }}
                        <span class="visually-hidden">notifikasi belum dibaca</span>
                    </span>
                @endif
            </a>

            <!-- Menu Lain -->
            <a href="{{ route('simpanan-user.index') }}" class="nav-link mx-3 text-dark">Simpanan</a>
            <a href="{{ route('pengajuan.index') }}" class="nav-link mx-3 text-dark">Pengajuan</a>
            <a href="{{ route('pinjaman-user.index') }}" class="nav-link mx-3 text-dark">Pinjaman</a>
            <a href="{{ route('saran.index') }}" class="nav-link mx-3 text-dark">Saran</a>

            <!-- Dropdown Profil -->
           <div class="dropdown">
    <button
        class="btn dropdown-toggle d-flex align-items-center"
        type="button"
        id="dropdownProfil"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        style="background: transparent; border: none;"
    >
        <img
            src="{{ auth()->user()->foto ? asset(auth()->user()->foto) : asset('images/default.png') }}"
            alt="Foto Profil"
            class="rounded-circle me-2"
            style="height: 30px; width: 30px; object-fit: cover;"
        >
        <span>{{ auth()->user()->name }}</span>
    </button>
    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="dropdownProfil">
        <li>
            <a class="dropdown-item" href="{{ route('profile') }}">
                <i class="bi bi-person me-2"></i> Profil
            </a>
        </li>
        <li>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="dropdown-item">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</div>

        </nav>
    </div>
</header>
