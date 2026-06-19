<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title> Kusuma Kos </title> <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/images/favicon.png"> <!-- Pignose Calender -->
    <link rel="stylesheet" href="/assets/plugins/pg-calendar/css/pignose.calendar.min.css"> <!-- Chartist -->
    <link rel="stylesheet" href="/assets/plugins/chartist/css/chartist.min.css">
    <link rel="stylesheet" href="/assets/plugins/chartist-plugin-tooltips/css/chartist-plugin-tooltip.css"> <!-- Datatable -->
    <link rel="stylesheet" href="/assets/plugins/tables/css/datatable/dataTables.bootstrap4.min.css"> <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="/assets/css/custom.css">
    <link href="{{ asset('assets/css/dashboard.css') }}" rel="stylesheet">
</head>

<body> <!--******************* Preloader start ********************-->
    <div id="preloader">
        <div class="loader"> <svg class="circular" viewBox="25 25 50 50">
                <circle class="path" cx="50" cy="50" r="20" fill="none" stroke-width="3" stroke-miterlimit="10" />
            </svg> </div>
    </div> <!--******************* Preloader end ********************--> <!--********************************** Main wrapper start ***********************************-->
    <div id="main-wrapper"> <!--********************************** Nav header start ***********************************-->
        <div class="nav-header">

            <a href="/" class="brand-logo">
                <img src="{{ asset('assets/images/logo-kost.JPEG') }}" alt="Logo Kusuma Kost">
                
            </a>

        </div> <!--********************************** Nav header end ***********************************--> <!--********************************** Header start ***********************************-->
        <div class="header">
            <div class="header-content clearfix">
                <div class="nav-control">
                    <div class="hamburger"> <span class="toggle-icon"><i class="icon-menu"></i></span> </div>
                </div>
                <div class="header-left custom-header">

                    <!-- SEARCH -->
                    <div class="search-area">
                        <input type="text" name="search" id="search-input" placeholder="Cari Kamar, Lokasi, Fasilitas...">
                        <i class="bi bi-search"></i>
                    </div>


                </div>
                @auth
                <div class="header-right">
                    <ul class="clearfix">
                        
                        <li class="icons dropdown">
                            <div class="user-img c-pointer position-relative" data-toggle="dropdown">
                                
                                <img src="/assets/images/user/1.png" height="40" width="40" alt="">
                                <span class="admin-name">Admin Cantik</span>
                            </div>
                            <div class="drop-down dropdown-profile animated fadeIn dropdown-menu">
                                <div class="dropdown-content-body">
                                    <ul>
                                        <li> <a href="/profil"><i class="icon-user"></i> <span>Profile</span></a> </li>
                                        <li><a href="/logout"><i class="icon-key"></i> <span>Logout</span></a></li>
                                    </ul>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                @endauth
            </div>
        </div> <!--********************************** Header end ti-comment-alt ***********************************--> <!--********************************** Sidebar start ***********************************-->
        <div class="nk-sidebar">
            <div class="nk-nav-scroll">
                <ul class="metismenu" id="menu">
                    <!-- MENU UTAMA -->
                    <li class="{{ request()->is('kusumakos') || request()->is('dashboard') || request()->is('/') ? 'active' : '' }}">
                        <a href="/dashboard">
                            <i class="bi bi-house-door menu-icon"></i>
                            <span class="nav-text">Beranda</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('admin/kamar') ? 'active' : '' }}">
                        <a href="/admin/kamar">
                            <i class="bi bi-list-ul menu-icon"></i>
                            <span class="nav-text">Daftar Kamar</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('admin/penghuni') ? 'active' : '' }}">
                        <a href="/admin/penghuni">
                            <i class="bi bi-people menu-icon"></i>
                            <span class="nav-text">Daftar Penghuni</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('admin/pemesanan*') || request()->is('admin/booking*') ? 'active' : '' }}">
                        <a href="/admin/pemesanan">
                            <i class="bi bi-receipt menu-icon"></i>
                            <span class="nav-text">Pemesanan</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('admin/ulasan*') ? 'active' : '' }}">
                        <a href="/admin/ulasan">
                            <i class="bi bi-star menu-icon"></i>
                            <span class="nav-text">Ulasan</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('admin/laporan') || request()->is('admin/laporan*') && !request()->is('admin/laporan-kost*') ? 'active' : '' }}">
                        <a href="/admin/laporan">
                            <i class="bi bi-chat-dots menu-icon"></i>
                            <span class="nav-text">Laporan & Masukan</span>
                        </a>
                    </li>
                    <!-- GARIS -->
                    <div class="sidebar-divider"></div>
                    <!-- MENU BAWAH -->
                    <li class="{{ request()->is('admin/laporan-kost*') ? 'active' : '' }}">
                        <a href="/admin/laporan-kost">
                            <i class="bi bi-graph-up-arrow menu-icon"></i>
                            <span class="nav-text">Laporan Kost</span>
                        </a>
                    </li>
                    <li class="{{ request()->is('admin/tentang-kami') ? 'active' : '' }}">
                        <a href="/admin/tentang-kami">
                            <i class="bi bi-info-circle menu-icon"></i>
                            <span class="nav-text">Tentang Kami</span>
                        </a>
                    </li>
                    <!-- HELP BOX -->
                    <div class="help-box">
                        <p>Butuh Bantuan?</p>
                        <small>
                            Hubungi kami via WhatsApp
                        </small>
                        <button>
                            <i class="bi bi-whatsapp"></i>
                            WhatsApp
                        </button>
                    </div>
                </ul>
            </div>
        </div> <!--********************************** Sidebar end ***********************************--> <!--********************************** Content body start ***********************************-->
        <div class="content-body">
            <div class="container-fluid pt-4">

                @yield('content')

            </div>
        </div> <!--********************************** Content body end ***********************************-->
        <!--********************************** Footer start ***********************************-->
        <div class="footer">
            <div class="copyright">
                <p>Copyright &copy; Designed & Developed by <a href="https://themeforest.net/user/kusumakos">kusumakos</a> 2018</p>
            </div>
        </div> <!--********************************** Footer end ***********************************-->
    </div> <!--********************************** Main wrapper end ***********************************--> <!--********************************** Scripts ***********************************-->
    <script src="/assets/plugins/common/common.min.js"></script>
    <script src="/assets/js/custom.min.js"></script>
    <script src="/assets/js/settings.js"></script>
    <script src="/assets/js/gleek.js"></script>
    <script src="/assets/js/styleSwitcher.js"></script> <!-- Chartjs -->
    <script src="/assets/plugins/chart.js/Chart.bundle.min.js"></script> <!-- Circle progress -->
    <script src="/assets/plugins/circle-progress/circle-progress.min.js"></script> <!-- Datamap -->
    <script src="/assets/plugins/d3v3/index.js"></script>
    <script src="/assets/plugins/topojson/topojson.min.js"></script>
    <script src="/assets/plugins/datamaps/datamaps.world.min.js"></script> <!-- Morrisjs -->
    <script src="/assets/plugins/raphael/raphael.min.js"></script>
    <script src="/assets/plugins/morris/morris.min.js"></script> <!-- Pignose Calender -->
    <script src="/assets/plugins/moment/moment.min.js"></script>
    <script src="/assets/plugins/pg-calendar/js/pignose.calendar.min.js"></script> <!-- ChartistJS -->
    <script src="/assets/plugins/chartist/js/chartist.min.js"></script>
    <script src="/assets/plugins/chartist-plugin-tooltips/js/chartist-plugin-tooltip.min.js"></script>
    <script src="/assets/js/dashboard/dashboard-1.js"></script> <!-- Datatable -->
    <script src="/assets/plugins/tables/js/jquery.dataTables.min.js"></script>
    <script src="/assets/plugins/tables/js/datatable/dataTables.bootstrap4.min.js"></script>
    <script src="/assets/plugins/tables/js/datatable-init/datatable-basic.min.js"></script>
    @stack('scripts')
</body>

</html>