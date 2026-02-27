<!doctype html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>@yield('title') SPK Siswa</title>
    <meta name="description" content="Sufee Admin - HTML5 Admin Template">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="apple-touch-icon" href="apple-icon.png">
    <link rel="shortcut icon" href="favicon.ico">
    <link rel="stylesheet" href="{{ asset('style/assets/css/normalize.css') }}">
    <link rel="stylesheet" href="{{ asset('style/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('style/assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('style/assets/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('style/assets/css/flag-icon.min.css') }}">
    <link rel="stylesheet" href="{{ asset('style/assets/css/cs-skin-elastic.css') }}">
    <link rel="stylesheet" href="{{ asset('style/assets/scss/style.css') }}">
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,600,700,800' rel='stylesheet' type='text/css'>

    <!-- Bootstrap CSS -->
    {{-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet"> --}}

    <!-- Bootstrap JS dan jQuery -->
    {{-- <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"> --}}

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <style>
        .pagination {
            display: flex;
            align-items: center;
        }

        .pagination .page-item {
            margin: 0 5px;
        }

        .pagination .page-link {
            border-radius: 5px;
            padding: 10px 15px;
            color: #007bff;
            border: 1px solid #007bff;
        }

        .pagination .page-link:hover {
            background-color: #007bff;
            color: white;
        }

        .pagination .active .page-link {
            background-color: #007bff;
            color: white;
            border: 1px solid #007bff;
        }

        .text-muted {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        
    </style>
    {{-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> <!-- Link to your external CSS file --> --}}
</head>

<body>


    <script src="{{ asset('style/assets/js/vendor/jquery-2.1.4.min.js') }}"></script>
    <script src="{{ asset('style/assets/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins.js') }}"></script>
    <script src="{{ asset('style/assets/js/main.js') }}"></script>


    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">
            <div class="navbar-header">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-menu"
                    aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                </button>
                <a class="navbar-brand" href="">SMAN 1 Pariangan</a>
                <a class="navbar-brand hidden" href="">
            </div>

            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    {{-- ADMIN --}}
                    @if(auth()->user()->role == 'admin')
                    <li>
                        <a href="{{ url('home') }}"> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>
                    <li>
                        <a href="{{ url('dt_siswa') }}"> <i class="menu-icon fa fa-puzzle-piece"></i>Data Siswa </a>
                    </li>
                    <li>
                        <a href="{{ url('dt_guru') }}"> <i class="menu-icon fa fa-puzzle-piece"></i>Data Tim Penilai </a>
                    </li>
                    <li>
                        <a href="{{ url('dt_kriteria') }}"> <i class="menu-icon fa fa-puzzle-piece"></i>Data Kriteria </a>
                    </li>
                    @endif

                   {{-- TIM PENILAI 1 --}}
                    @if(auth()->user()->role == 'tim_penilai_1')
                    <li> 
                        <a href="{{ url('home') }}"> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>
                    <li>
                        <a href="{{ url('penilaian_siswa/X') }}"> <i class="menu-icon fa fa-calculator"></i> Penilaian Kelas X</a>
                    </li>
                    @endif

                    {{-- TIM PENILAI 2 --}}
                    @if(auth()->user()->role == 'tim_penilai_2')
                    <li> 
                        <a href="{{ url('home') }}"> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>
                    <li>
                        <a href="{{ url('penilaian_siswa/XI') }}"> <i class="menu-icon fa fa-calculator"></i> Penilaian Kelas XI</a>
                    </li>
                    @endif

                    {{-- TIM PENILAI 3 --}}
                    @if(auth()->user()->role == 'tim_penilai_3')
                    <li> 
                        <a href="{{ url('home') }}"> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>
                    <li>
                        <a href="{{ url('penilaian_siswa/XII') }}"> <i class="menu-icon fa fa-calculator"></i> Penilaian Kelas XII</a>
                    </li>
                    @endif



                     {{-- KEPALA SEKOLAH --}}
                    @if(auth()->user()->role == 'kepala_sekolah')
                    <li>
                        <a href="{{ url('home') }}"> <i class="menu-icon fa fa-dashboard"></i>Dashboard </a>
                    </li>
                    @endif


                    {{-- SEMUA ROLE --}}
                    
                    <li class="menu-item-has-children dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="menu-icon fa fa-calculator"></i>
                                <span class="text-white">Data Perhitungan</span>
                            </a>

                            <ul class="sub-menu children dropdown-menu">
                                <li>
                                    <a href="{{ url('d_hitung?kelas=X') }}"><i class="fa fa-angle-right"></i> Kelas X
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('d_hitung?kelas=XI') }}"><i class="fa fa-angle-right"></i> Kelas XI
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ url('d_hitung?kelas=XII') }}"><i class="fa fa-angle-right"></i> Kelas XII
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li>
                        <a href="{{ url('ha_seleksi') }}"> <i class="menu-icon fa fa-puzzle-piece"></i>Hasil Seleksi </a>
                    </li>
                        <li>
                        <a href="{{ url('logout') }}"> <i class="menu-icon fa fa-arrow-left"></i>Log Out </a>
                    </li>
                    


                </ul>
            </div><!-- /.navbar-collapse -->
        </nav>
    </aside><!-- /#left-panel -->

    <div id="right-panel" class="right-panel">
        <header id="header" class="header">
            <div class="header-menu">
                <div class="col-sm-7">
                    <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
                    <div class="header-left">

                        <div class="form-inline">
                            <form class="search-form">
                                <input class="form-control mr-sm-2" type="text" placeholder="Search ..."
                                    aria-label="Search">
                                <button class="search-close" type="submit"><i class="fa fa-close"></i></button>
                            </form>
                        </div>

                        <div class="dropdown for-notification">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="notification"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class=""></i>
                                <span class=""></span>
                            </button>
                            <div class="dropdown-menu" aria-labelledby="notification">
                                <p class="red">You have 3 Notification</p>
                                <a class="dropdown-item media bg-flat-color-1" href="#">
                                    <i class="fa fa-check"></i>
                                    <p>Server #1 overloaded.</p>
                                </a>
                                <a class="dropdown-item media bg-flat-color-4" href="#">
                                    <i class="fa fa-info"></i>
                                    <p>Server #2 overloaded.</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-sm-5">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                        </a>
                    </div>

                    <div class="language-select dropdown" id="language-select">
                        <a class="dropdown-toggle" href="#" data-toggle="dropdown" id="language"
                            aria-haspopup="true" aria-expanded="true">
                            <i class="flag-icon flag-icon-indonesia"></i>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="language">
                            <div class="dropdown-item">
                                <span class="flag-icon flag-icon-fr"></span>
                            </div>
                            <div class="dropdown-item">
                                <i class="flag-icon flag-icon-es"></i>
                            </div>
                            <div class="dropdown-item">
                                <i class="flag-icon flag-icon-us"></i>
                            </div>
                            <div class="dropdown-item">
                                <i class="flag-icon flag-icon-it"></i>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </header><!-- /header -->

        @yield('breadcrumbs')
        @yield('content')

    </div>

</body>

</html>
