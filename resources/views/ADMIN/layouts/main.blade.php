<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <title>.:Web - @yield('title'):.!</title>

    <style>
        /* SIDEBAR */
        .sidebar {
            background-color: #2994A4;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 305px;
            z-index: 100;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            scrollbar-width: none;
            border-top-right-radius: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.15);
            margin: 0;
        }

        .sidebar-header {
            color: white;
            font-weight: bold;
            font-size: 20px;
            padding: 20px 15px 10px;
            line-height: 1.3;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            text-align: left;
            margin-bottom: 15px;
        }

        .sidebar .nav-link {
            color: white;
            font-size: 25px;
            margin-top: 10px;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 50px;
            transition: all 0.25s ease;
            width: 260px;
            padding-left: 30px;

        }

        .sidebar .nav-link:hover {
            background-color: #1f7c88;
            color: #fff;
            transform: translateX(5px);
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
        }

        .sidebar .nav-link.active {
            background-color: #1f6f82;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
            border-left: 4px solid #fff;
        }

        .nav-link.active-parent {
            background-color: #1f6f82 !important;
            color: #fff !important;
            border-radius: 50px;
            border-left: 4px solid #fff;
        }

        .submenu {
            padding-left: 45px;
            transition: 0.3s;
        }

        .submenu .nav-link {
            font-size: 15px;
            width: 220px;
            background-color: transparent;
            margin-top: 5px;
        }

        .submenu .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .sidebar-footer {
            margin-top: auto;
            color: white;
            font-size: 20px;
            text-align: left;
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            opacity: 0.9;
        }

        .sidebar-footer i {
            margin-right: 6px;
        }

        /* HEADER */
        .header {
            background-color: #FFFFFF;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            padding: 18px 25px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 70px;
            z-index: 50;
            border-bottom-left-radius: 15px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        .header .btn {
            border-radius: 8px;
            transition: 0.3s;
        }

        .header .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* MAIN CONTENT */
        .main-content {
            margin-left: 300px;
            padding: 20px;
            padding-top: 100px;
            background-color: #f6f9fb;
            min-height: 100vh;
        }

        .content {
            padding: 20px;
        }

        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
        }

        .card-header {
            background-color: #fff;
            border-bottom: 2px solid #e9ecef;
        }

        .card-header h4 {
            color: #006d77;
            font-weight: 600;
        }

        .breadcrumb {
            background: transparent;
            padding-left: 0;
            margin-bottom: 15px;
            font-size: 15px;
        }

        .breadcrumb-item+.breadcrumb-item::before {
            color: #6c757d;
        }

        .btn {
            border-radius: 8px;
        }

        .btn-success {
            margin-bottom: 15px;
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .table th {
            background-color: #2994A4;
            color: white;
            font-weight: 500;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f9fa;
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 250px;
            }

            .main-content {
                margin-left: 250px;
            }

            .header {
                left: 250px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding-top: 80px;
            }

            .header {
                left: 0;
                right: 0;
            }
        }
    </style>

</head>

<body>
    @php
        function isActiveMenu($patterns)
        {
            foreach ((array) $patterns as $pattern) {
                if (request()->is($pattern)) {
                    return true;
                }
            }
            return false;
        }

        function isActiveSubMenu($patterns)
        {
            foreach ((array) $patterns as $pattern) {
                if (request()->is($pattern)) {
                    return 'active';
                }
            }
            return '';
        }
    @endphp

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="sidebar d-flex flex-column">
                <div>
                    <div class="sidebar-header">
                        WEB DANA PENSIUN <br> SEKOLAH KRISTEN
                    </div>

                    <div class="nav flex-column nav-pills">
                        @if (Auth::user()->jabatan == 'Administrator')
                            <a class="nav-link {{ request()->is('home') ? 'active' : '' }}" href="/home">
                                <i class="bi bi-house-door-fill"></i> Home
                            </a>
                        @endif
                        @if (Auth::user()->jabatan == 'Operator')
                            <a class="nav-link {{ request()->is('/operator1') ? 'active' : '' }}" href="/operator1">
                                <i class="bi bi-house-door-fill"></i> Home
                            </a>
                        @endif
                        @if (Auth::user()->jabatan == 'Operator Mitra')
                            <a class="nav-link {{ request()->is('/operator2/menu') ? 'active' : '' }}"
                                href="/operator2/menu">
                                <i class="bi bi-house-door-fill"></i> Home
                            </a>
                        @endif
                        @if (Auth::user()->jabatan == 'Kepala Kantor')
                            <a class="nav-link {{ request()->is('/kepala/menu') ? 'active' : '' }}" href="/kepala/menu">
                                <i class="bi bi-house-door-fill"></i> Home
                            </a>
                        @endif

                        @if (
                                                Auth::user()->jabatan == 'Administrator' ||
                                                Auth::user()->jabatan == 'Kepala Kantor' ||
                                                Auth::user()->jabatan == 'Operator'
                                            )
                                            <!-- PESERTA -->
                                            <a class="nav-link {{ request()->is('admin/daftarpeserta*') ||
                            request()->is('daftarpesertaadmin*') ||
                            request()->is('pendaftaranpesertaadmin*') ||
                            request()->is('ubahpesertaadmin*') ||
                            request()->is('detailpesertaadmin*') ||
                            request()->is('tanggunganpesertaadmin*') ||
                            request()->is('ahliwarispesertaadmin*') ||
                            request()->is('tambahahliwarispeserta*') ||
                            request()->is('tambahkeluarga*') ||
                            request()->is('editanggotaahliwarispesertaadmin*')
                            ? 'active'
                            : '' }}" href="{{ route('admin.daftarpeserta') }}">
                                                <i class="bi bi-person-lines-fill mr-2"></i> Peserta
                                            </a>
                        @endif

                        @if (
                                                    Auth::user()->jabatan == 'Administrator' ||
                                                    Auth::user()->jabatan == 'Kepala Kantor' ||
                                                    Auth::user()->jabatan == 'Operator Mitra'
                                                )
                                                <!-- MITRA -->
                                                @php
                                                    $mitraPatterns = [
                                                        'mitradansekolahadmin*',
                                                        'nilaiaktuariaadmin*',
                                                        'datanilaiaktuariaadmin*',
                                                        'nilaiaktuaria*',
                                                        'listmitraadmin*',
                                                        'unit/edit*',
                                                        'mitra/edit*',
                                                        'inputmitraadmin*',
                                                        'inputsekolahadmin*',
                                                        'editmitraadmin*',
                                                    ];
                                                @endphp
                                                <a class="nav-link d-flex align-items-left {{ isActiveMenu($mitraPatterns) ? 'active-parent' : '' }}"
                                                    href="#mitraMenu" data-toggle="collapse"
                                                    aria-expanded="{{ isActiveMenu($mitraPatterns) ? 'true' : 'false' }}">
                                                    <i class="bi bi-building mr-2"></i> Mitra
                                                    <i class="bi bi-caret-down-fill ml-auto"></i>
                                                </a>
                                                <div class="collapse {{ isActiveMenu($mitraPatterns) ? 'show' : '' }}" id="mitraMenu">
                                                    <div class="submenu">
                                                        <a class="nav-link {{ isActiveSubMenu([
                                'mitradansekolahadmin*',
                                'inputmitraadmin*',
                                'inputsekolahadmin*',
                                'listmitraadmin*',
                                'listmitraadminedit*',
                                'editmitraadmin*',
                                'unit/edit*',
                                'mitra/edit*',
                            ])
                                ? 'active'
                                : '' }}" href="/mitradansekolahadmin">
                                                            Mitra & Sekolah
                                                        </a>

                                                        <a class="nav-link {{ isActiveSubMenu(['nilaiaktuariaadmin*', 'datanilaiaktuariaadmin*', 'nilaiaktuaria*']) ? 'active' : '' }}"
                                                            href="/nilaiaktuariaadmin">
                                                            Nilai Aktuaria
                                                        </a>
                                                    </div>
                                                </div>
                        @endif

                        @if (Auth::user()->jabatan == 'Administrator' || Auth::user()->jabatan == 'Kepala Kantor')
                            <!-- KEPERSERTAAN -->
                            @php
                                $kepersertaanPatterns = [
                                    'iuranpesertaadmin*',
                                    'simulasi*',
                                    'editcatat*',
                                    'detailmitraadmin*',
                                    'riwayatiuranadmin*',
                                    'bukamitraadmin*',
                                    'daftarpesertaiuranadmin*',
                                    'catatiuran*',
                                    'editiuranpeserta*',
                                ];
                            @endphp

                            <a class="nav-link d-flex align-items-left {{ isActiveMenu($kepersertaanPatterns) ? 'active-parent' : '' }}"
                                href="#kepersertaanMenu" data-toggle="collapse"
                                aria-expanded="{{ isActiveMenu($kepersertaanPatterns) ? 'true' : 'false' }}">
                                <i class="bi bi-person-lines-fill mr-2"></i> Kepersertaan
                                <i class="bi bi-caret-down-fill ml-auto"></i>
                            </a>

                            <div class="collapse {{ isActiveMenu($kepersertaanPatterns) ? 'show' : '' }}"
                                id="kepersertaanMenu">
                                <div class="submenu">
                                    <a class="nav-link {{ isActiveSubMenu(['iuranpesertaadmin*', 'detailmitraadmin*', 'riwayatiuranadmin*', 'bukamitraadmin*', 'daftarpesertaiuranadmin*', 'catatiuran*', 'editiuranpeserta*', 'editcatat*']) ? 'active' : '' }}"
                                        href="/iuranpesertaadmin">
                                        Iuran Peserta
                                    </a>

                                    <a class="nav-link {{ isActiveSubMenu(['simulasi*']) ? 'active' : '' }}"
                                        href="/simulasi">
                                        Simulasi Kepersertaan
                                    </a>
                                </div>
                            </div>

                            <!-- KEPENSIUNAN -->
                            @php
                                $kepensiunanPatterns = [
                                    'pengajuanpensiun*',
                                    'formpengajuanpensiunadmin*',
                                    'daftarpensiunadmin*',
                                    'lihatpensiun*',
                                    'pilihpensiun*',
                                    'manfaat*',
                                    'riwayatmanfaat*',
                                    'detailpesertapensiun*',
                                    'detailpesertaaktif*',
                                    'terminasipensiun*',
                                    'editpensiunadmin*',
                                    'pensiun/edit*',
                                    'pensiun/update*',
                                    'cetakmanfaat*',
                                    'editpensiun*',
                                    'cekmanfaat*',
                                    'detailterminasipensiunadmin*',
                                ];
                            @endphp

                            <a class="nav-link d-flex align-items-left {{ isActiveMenu($kepensiunanPatterns) ? 'active-parent' : '' }}"
                                role="button" data-toggle="collapse" href="#kepensiunanMenu"
                                aria-expanded="{{ isActiveMenu($kepensiunanPatterns) ? 'true' : 'false' }}"
                                aria-controls="kepensiunanMenu">
                                <i class="bi bi-person"></i> Kepensiunan
                                <i class="bi bi-caret-down-fill ml-auto"></i>
                            </a>

                            <div class="collapse {{ isActiveMenu($kepensiunanPatterns) ? 'show' : '' }}"
                                id="kepensiunanMenu">
                                <div class="submenu">
                                    <a class="nav-link {{ isActiveSubMenu(['pengajuanpensiun*', 'formpengajuanpensiunadmin*', 'editpensiun*']) ? 'active' : '' }}"
                                        href="/pengajuanpensiun">
                                        Pencatatan Pensiun
                                    </a>

                                    <a class="nav-link {{ isActiveSubMenu(['Kepensiunan*', 'lihatpensiun*', 'detailpesertaaktif*', 'pensiun/edit*']) ? 'active' : '' }}"
                                        href="/lihatpensiun">
                                        Lihat
                                    </a>

                                    <a class="nav-link {{ isActiveSubMenu(['manfaat*', 'cetakmanfaat*', 'cekmanfaat*']) ? 'active' : '' }}"
                                        href="/manfaat">
                                        Pemberian Manfaat
                                    </a>

                                    <a class="nav-link {{ isActiveSubMenu(['riwayatmanfaat*', 'pilihpensiun*', 'detailpesertapensiun*']) ? 'active' : '' }}"
                                        href="/riwayatmanfaat">
                                        Riwayat
                                    </a>

                                    <a class="nav-link {{ isActiveSubMenu(['terminasipensiun*', 'detailterminasipensiunadmin*']) ? 'active' : '' }}"
                                        href="/terminasipensiun">
                                        Terminasi
                                    </a>
                                </div>
                            </div>
                        @endif

                        @if (Auth::user()->jabatan == 'Administrator')
                            <!-- MASTER -->
                            @php
                                $masterPatterns = [
                                    'faktornilai*',
                                    'indeks*',
                                    'sukubunga*',
                                    'peraturan*',
                                    'otorisasi*'
                                ];
                                $isMasterActive = isActiveMenu($masterPatterns);
                            @endphp

                            <a class="nav-link d-flex align-items-left {{ $isMasterActive ? 'active-parent' : '' }}"
                                href="#masterMenu" data-toggle="collapse"
                                aria-expanded="{{ $isMasterActive ? 'true' : 'false' }}">
                                <i class="bi bi-gear"></i> Master
                                <i class="bi bi-caret-down-fill ml-auto"></i>
                            </a>

                            <div class="collapse {{ $isMasterActive ? 'show' : '' }}" id="masterMenu">
                                <div class="submenu">
                                    <a class="nav-link {{ isActiveSubMenu(['faktornilai*']) }}" href="/faktornilai">Faktor
                                        Nilai</a>

                                    <a class="nav-link {{ isActiveSubMenu(['indeks*']) }}" href="/indeks">Faktor Penghargaan</a>

                                    <a class="nav-link {{ isActiveSubMenu(['sukubunga*']) }}" href="/sukubunga">Suku
                                        Bunga</a>

                                    <a class="nav-link {{ isActiveSubMenu(['peraturan*']) }}"
                                        href="/peraturan">Peraturan</a>

                                    <!-- OTORISASI -->
                                    <a class="nav-link {{ isActiveSubMenu(['otorisasi*']) }}"
                                        href="/otorisasi">Otorisasi</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Footer Sidebar -->
                <div class="sidebar-footer">
                    <small class="text-white">
                        <i class="bi bi-building"></i>
                        Fakultas Teknologi Informasi<br>
                        Universitas Kristen Satya Wacana<br>
                        <i class="bi bi-envelope"></i>
                        fti@uksw.edu
                    </small>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">
            <div class="header">
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" data-toggle="dropdown"
                        style="background-color: #2994A4; color: white;">
                        <i class="bi bi-person-square"></i> {{ Auth::user()->namalengkap ?? '' }}
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="#">{{ Auth::user()->namalengkap ?? '' }}</a>
                        <a class="dropdown-item" href="/logout">Logout</a>
                    </div>
                </div>
            </div>

            <div class="content">
                @yield('breadcrumb')
                <div class="card">
                    <div class="card-header">
                        <h4 class="text-center">@yield('title')</h4>
                    </div>
                    <div class="card-body">
                        @yield('artikel')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>

    @yield('script')
</body>

</html>