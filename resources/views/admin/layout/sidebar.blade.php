<aside class="text-white shadow"
    style="background-color: #28a745; height: calc(100vh - 60px); width: 250px; position: fixed; top: 60px; left: 0; z-index: 1000; overflow-y: auto; padding: 1.5rem;
              scrollbar-width: none; -ms-overflow-style: none;">
    <style>
        aside::-webkit-scrollbar {
            display: none;
        }
    </style>


    <ul class="nav flex-column">
        <li class="nav-item mb-2">
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link text-white text-decoration-none d-flex align-items-center px-0">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        {{-- === DATA === --}}
        <li class="nav-item mb-2">
            <button
                class="btn btn-link text-white w-100 text-start d-flex justify-content-between align-items-center px-0 text-decoration-none"
                data-bs-toggle="collapse" data-bs-target="#dataCollapse" aria-expanded="false">
                <span><i class="bi bi-folder me-2"></i> Data</span>
                <i class="bi bi-chevron-down small"></i>
            </button>
            <div class="collapse" id="dataCollapse">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a href="{{ route('anggota.index') }}"
                            class="nav-link text-white text-decoration-none d-flex align-items-center ps-3">
                            <i class="bi bi-person me-2"></i> Anggota
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pengurus.index') }}"
                            class="nav-link text-white text-decoration-none d-flex align-items-center ps-3">
                            <i class="bi bi-person-badge me-2"></i> Pengurus
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pengawas.index') }}"
                            class="nav-link text-white text-decoration-none d-flex align-items-center ps-3">
                            <i class="bi bi-shield-lock me-2"></i> Pengawas
                        </a>
                    </li>
                </ul>

            </div>
        </li>
        {{-- === SIMPANAN === --}}
        <li class="nav-item mb-2">
            <a href="{{ route('simpanan.index') }}"
                class="nav-link text-white text-decoration-none d-flex align-items-center px-0">
                <i class="bi bi-cash-coin me-2"></i> Simpanan
            </a>
        </li>
          <li class="nav-item mb-2">
            <a href="{{ route('admin.pengajuan.index') }}"
                class="nav-link text-white text-decoration-none d-flex align-items-center px-0">
                <i class="bi bi-file-earmark-text me-2"></i> Pengajuan
            </a>
        </li>
        {{-- === PEMASUKAN === --}}
       <li class="nav-item mb-2">
    <button
        class="btn btn-link text-white w-100 text-start d-flex justify-content-between align-items-center px-0 text-decoration-none"
        data-bs-toggle="collapse" data-bs-target="#pemasukanCollapse" aria-expanded="false">
        <span><i class="bi bi-cash-stack me-2"></i> Pemasukan</span>
        <i class="bi bi-chevron-down small"></i>
    </button>
    <div class="collapse" id="pemasukanCollapse">
        <ul class="nav flex-column ms-3">
            <li class="nav-item">
                <a href="{{ route('pemasukan_bansos.index') }}"
                    class="nav-link text-white text-decoration-none ps-3">
                    <i class="bi bi-cash me-2"></i> Bansos
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pemasukan_p3kum.index') }}"
                    class="nav-link text-white text-decoration-none ps-3">
                    <i class="bi bi-bank me-2"></i> P3KUM
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pemasukan_pinjaman.index') }}"
                    class="nav-link text-white text-decoration-none ps-3">
                    <i class="bi bi-wallet2 me-2"></i> Simpanan Anggota
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pemasukan.index') }}"
                    class="nav-link text-white text-decoration-none ps-3">
                    <i class="bi bi-stack me-2"></i> Seluruh
                </a>
            </li>
        </ul>
    </div>
</li>
<li class="nav-item mb-2">
    <button
        class="btn btn-link text-white w-100 text-start d-flex justify-content-between align-items-center px-0 text-decoration-none"
        data-bs-toggle="collapse" data-bs-target="#pengeluaranCollapse" aria-expanded="false">
        <span><i class="bi bi-currency-exchange me-2"></i> Pengeluaran</span>
        <i class="bi bi-chevron-down small"></i>
    </button>
    <div class="collapse" id="pengeluaranCollapse">
        <ul class="nav flex-column ms-3">
            <li class="nav-item">
                <a href="{{ route('pengeluaran_bansos.index') }}"
                    class="nav-link text-white text-decoration-none ps-3">
                    <i class="bi bi-cash me-2"></i> Bansos
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pengeluaran_p3kum.index') }}"
                    class="nav-link text-white text-decoration-none ps-3">
                    <i class="bi bi-bank me-2"></i> P3KUM
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pengeluaran_pinjaman.index') }}"
                    class="nav-link text-white text-decoration-none ps-3">
                    <i class="bi bi-wallet2 me-2"></i> Simpanan Anggota
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('pengeluaran.index') }}"
                    class="nav-link text-white text-decoration-none ps-3">
                    <i class="bi bi-stack me-2"></i> Seluruh
                </a>
            </li>
        </ul>
    </div>
</li>


        {{-- === INVENTARIS === --}}
        <li class="nav-item mb-2">
            <a href="{{ route('inventaris.index') }}"
                class="nav-link text-white text-decoration-none d-flex align-items-center px-0">
                <i class="bi bi-archive me-2"></i> Inventaris
            </a>
        </li>


        <li class="nav-item mb-2">
            <a href="{{ route('shu.index') }}"
                class="nav-link text-white text-decoration-none d-flex align-items-center px-0">
                <i class="bi bi-cash-coin me-2"></i> SHU
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="{{ route('saran_anggota.index') }}"
                class="nav-link text-white text-decoration-none d-flex align-items-center px-0">
                <i class="bi bi-chat me-2"></i> Saran Anggota
            </a>
        </li>
        {{-- === SURAT === --}}
        <li class="nav-item mb-2">
            <button
                class="btn btn-link text-white w-100 text-start d-flex justify-content-between align-items-center px-0 text-decoration-none"
                data-bs-toggle="collapse" data-bs-target="#suratCollapse" aria-expanded="false">
                <span><i class="bi bi-envelope me-2"></i> Surat</span>
                <i class="bi bi-chevron-down small"></i>
            </button>
            <div class="collapse" id="suratCollapse">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item"><a href="{{ route('surat_masuk.index') }}"
                            class="nav-link text-white text-decoration-none ps-3"><i
                                class="bi bi-envelope-open me-2"></i> Surat Masuk</a></li>
                    <li class="nav-item"><a href="{{ route('surat_keluar.index') }}"
                            class="nav-link text-white text-decoration-none ps-3"><i class="bi bi-send me-2"></i>
                            Surat
                            Keluar</a></li>
                </ul>
            </div>
        </li>

        {{-- === HASIL RAPAT === --}}
        <li class="nav-item mb-2">
            <button
                class="btn btn-link text-white w-100 text-start d-flex justify-content-between align-items-center px-0 text-decoration-none"
                data-bs-toggle="collapse" data-bs-target="#rapatCollapse" aria-expanded="false">
                <span><i class="bi bi-people me-2"></i> Hasil Rapat</span>
                <i class="bi bi-chevron-down small"></i>
            </button>
            <div class="collapse" id="rapatCollapse">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a href="{{ route('rapat_anggota.index') }}"
                            class="nav-link text-white text-decoration-none ps-3">
                            <i class="bi bi-person-lines-fill me-2"></i> Anggota
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('rapat_pengurus.index') }}"
                            class="nav-link text-white text-decoration-none ps-3">
                            <i class="bi bi-person-video2 me-2"></i> Pengurus
                        </a>
                    </li>
                </ul>
            </div>
        </li>



        {{-- === SARAN === --}}
        {{-- <li class="nav-item mb-4">
            <button
                class="btn btn-link text-white w-100 text-start d-flex justify-content-between align-items-center px-0 text-decoration-none"
                data-bs-toggle="collapse" data-bs-target="#saranCollapse" aria-expanded="false">
                <span><i class="bi bi-chat-dots me-2"></i> Saran</span>
                <i class="bi bi-chevron-down small"></i>
            </button>
            <div class="collapse" id="saranCollapse">
                <ul class="nav flex-column ms-3">
                    <li class="nav-item">
                        <a href="{{ route('saran_anggota.index') }}"
                            class="nav-link text-white text-decoration-none ps-3">
                            <i class="bi bi-chat-left-text me-2"></i> Anggota
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('saran_pejabat.index') }}"
                            class="nav-link text-white text-decoration-none ps-3">
                            <i class="bi bi-chat-left-dots me-2"></i> Pejabat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('saran_pengawas.index') }}"
                            class="nav-link text-white text-decoration-none ps-3">
                            <i class="bi bi-chat-left-quote me-2"></i> Pengawas
                        </a>
                    </li>
                </ul>
            </div>
        </li> --}}


    </ul>
</aside>
