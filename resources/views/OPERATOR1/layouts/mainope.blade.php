<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <title>.:Web - @yield('title'):.!</title>

    <style>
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
            font-size: 23px;
            padding: 20px 15px 10px;
            line-height: 1.3;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            text-align: left;
            margin-bottom: 15px;
        }

        .sidebar .nav-link {
            color: white;
            font-size: 17px;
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

        .main-content {
            margin-left: 300px;
            padding: 20px;
            padding-top: 100px;
            background-color: #f6f9fb;
            min-height: 100vh;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Operator -->
            <div class="sidebar d-flex flex-column">
                <div>
                    <div class="sidebar-header">
                        WEB DANA PENSIUN <br> SEKOLAH KRISTEN
                    </div>

                    <div class="nav flex-column nav-pills">
                        <a class="nav-link {{ request()->is('operator1') ? 'active' : '' }}" href="operator1">
                            <i class="bi bi-house-door-fill"></i> Home
                        </a>

                      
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
                        request()->is('tambahkeluarga*') ||
                        request()->is('editanggotaahliwarispesertaadmin*')
                            ? 'active'
                            : '' }}"
                            href="{{ route('admin.daftarpeserta') }}">
                            <i class="bi bi-person-lines-fill mr-2"></i> Peserta
                        </a>
                    </div>
                </div>

                <div class="sidebar-footer mt-auto p-3 text-white">
                    <small>
                        <i class="bi bi-building"></i> Fakultas Teknologi Informasi<br>
                        Universitas Kristen Satya Wacana<br>
                        <i class="bi bi-envelope"></i> fti@uksw.edu
                    </small>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content">
            <div class="header">
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" data-toggle="dropdown" style="background-color: #2994A4; color: white;">
                        <i class="bi bi-person-square"></i> OPERATOR
                    </button>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="#">{{ Auth::user()->name ?? '' }}</a>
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

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"></script>

    @yield('script')
</body>

</html>