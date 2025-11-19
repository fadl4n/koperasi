<header class="sticky-top bg-white shadow-sm border-bottom" style="z-index: 1050;">
    <div class="container-fluid px-4 py-2 d-flex align-items-center justify-content-between">
        <!-- Branding Kiri -->
        <div class="d-flex align-items-center">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="height: 40px;" class="me-2">
            <h5 class="mb-0 fw-bold" style="color: #28a745;">Koperasi Tunas Inti</h5>
        </div>

        <!-- Dropdown Profil Kanan -->
        <div class="dropdown">
            <button
                class="btn btn-light border d-flex align-items-center px-3 py-2 shadow-sm rounded-pill dropdown-toggle"
                type="button" id="dropdownProfileButton" data-bs-toggle="dropdown" aria-expanded="false">
                {{-- Foto profil user --}}
                <img src="{{ Auth::user()->image ? asset('storage/' . Auth::user()->image) : asset('images/default.png') }}"
                    alt="Foto Profil" width="32" height="32" class="rounded-circle me-2"
                    style="object-fit: cover;">


                {{-- Nama pengguna --}}
                <span class="fw-semibold">{{ Auth::user()->name ?? 'Admin' }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end mt-2 shadow-sm" aria-labelledby="dropdownProfileButton"
                style="min-width: 200px;">
                <li>
                    <a class="dropdown-item d-flex align-items-center" href="{{ route('profile') }}">
                        <i class="bi bi-person me-2 text-secondary"></i> Profil
                    </a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item d-flex align-items-center">
                            <i class="bi bi-box-arrow-right me-2 text-danger"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
