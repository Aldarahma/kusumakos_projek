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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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

                <img
                    src="{{ asset('assets/images/logo-kost.JPEG') }}"
                    alt="Logo Kusuma Kost">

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

                        <input type="text"
                            placeholder="Cari Kamar, Lokasi, Fasilitas......">

                        <i class="icon-magnifier"></i>

                    </div>

                    <!-- NOTIF -->
                    @auth
                    <div class="notif-dropdown dropdown">
                        <div class="notif-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="icon-bell"></i>
                            @if($newNotifCount > 0)
                                <span class="notif-badge">{{ $newNotifCount > 99 ? '99+' : $newNotifCount }}</span>
                            @endif
                        </div>
                        <div class="dropdown-menu dropdown-menu-right notif-menu animated fadeIn">
                            <div class="notif-menu-header">
                                <h6>Notifikasi</h6>
                                @if($newNotifCount > 0)
                                    <span class="notif-menu-count">{{ $newNotifCount }} baru</span>
                                @endif
                            </div>
                            <div class="notif-menu-body">
                                @forelse($recentNotifs as $notif)
                                    <div class="dropdown-item notif-item {{ !$notif->is_read ? 'notif-item-unread' : '' }}"
                                         style="cursor:default;">
                                        <div class="notif-item-icon">
                                            @if($notif->type == 'booking' || $notif->type == 'booking_status')
                                                <i class="bi bi-calendar-check"></i>
                                            @else
                                                <i class="bi bi-chat-dots"></i>
                                            @endif
                                        </div>
                                        <div class="notif-item-content">
                                            <strong>{{ $notif->title }}</strong>
                                            <small>{{ $notif->created_at->diffForHumans() }}</small>
                                        </div>
                                        @if(!$notif->is_read)
                                            <span class="notif-dot"></span>
                                        @endif
                                    </div>
                                @empty
                                    <div class="notif-empty">
                                        <i class="bi bi-bell-slash"></i>
                                        <p>Tidak ada notifikasi</p>
                                    </div>
                                @endforelse
                            </div>
                            @if($recentNotifs->isNotEmpty())
                                <div class="notif-menu-footer">
                                    <a href="/notifikasi" style="cursor:pointer;">
                                        Lihat Semua
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                    @endauth
                    @guest
                    <div class="notif-icon">
                        <i class="icon-bell"></i>
                    </div>
                    @endguest
                </div>
                @auth
                <div class="header-right">
                    <ul class="clearfix">
                        <li class="icons dropdown">
                            <div class="user-img c-pointer position-relative" data-toggle="dropdown"> <span class="activity active"></span> <img src="/assets/images/user/1.png" height="40" width="40" alt=""> </div>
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
                    <li class="{{ request()->is('kusumakos') ? 'active' : '' }}">
                        <a href="/kusumakos">
                            <i class="bi bi-house-door menu-icon"></i>
                            <span class="nav-text">
                                Beranda
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="/daftar-kamar">
                            <i class="bi bi-grid menu-icon"></i>
                            <span class="nav-text">
                                Daftar Kamar
                            </span>
                        </a>
                    </li>
                    <li class="{{ request()->is('rincian-kamar') ? 'active' : '' }}">
                        <a href="/rincian-kamar">
                            <i class="bi bi-building menu-icon"></i>
                            <span class="nav-text">
                                Rincian Kamar
                            </span>
                        </a>
                    </li>
                    <li class="{{ request()->is('pemesanan-kamar') ? 'active' : '' }}">
                        <a href="/pemesanan-kamar">
                            <i class="bi bi-card-checklist menu-icon"></i>
                            <span class="nav-text">
                                Pemesanan kamar
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="/riwayat">
                            <i class="bi bi-clock-history menu-icon"></i>
                            <span class="nav-text">
                                Riwayat Pemesanan
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="/peraturan">
                            <i class="bi bi-exclamation-circle menu-icon"></i>
                            <span class="nav-text">
                                Peraturan Kost
                            </span>
                        </a>
                    </li>
                    <!-- GARIS -->
                    <div class="sidebar-divider"></div>
                    <!-- MENU BAWAH -->
                    <li>
                        <a href="/pengaturan">
                            <i class="bi bi-gear menu-icon"></i>
                            <span class="nav-text">
                                Pengaturan Akun
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="/laporan">
                            <i class="bi bi-chat-dots menu-icon"></i>
                            <span class="nav-text">
                                Masukan & Laporan
                            </span>
                        </a>
                    </li>
                    <li>
                        <a href="/tentang-kami">
                            <i class="bi bi-info-circle menu-icon"></i>
                            <span class="nav-text">
                                Tentang Kami
                            </span>
                        </a>
                    </li>
                    <!-- HELP BOX -->
                    <div class="help-box">
                        <p>Butuh Bantuan?</p>
                        <small>
                            Hubungi kami via WhatsApp
                        </small>
                        <a href="https://wa.me/6281234567890?text=Halo%20Kusuma%20Kost,%20saya%20ingin%20bertanya"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="help-box-wa-btn">
                            <i class="bi bi-whatsapp"></i>
                            WhatsApp
                        </a>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Notification clicks are disabled — items are preview only. --}}

    @stack('scripts')
</body>

</html>