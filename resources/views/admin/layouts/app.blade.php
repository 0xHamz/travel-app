<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Travel App')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Titillium+Web:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
    /* Sidebar overlay */
    #sidebar-wrapper {
        position: fixed;
        top: 0;
        left: -220px; /* default collapsed */
        width: 220px;
        height: 100%;
        background: #fff;
        border-right: 1px solid #ddd;
        transition: all 0.3s ease;
        z-index: 9999;
        overflow-y: auto;
    }
    #sidebar-wrapper.active {
        left: 0;
    }
    /* Konten tetap lebar penuh */
    #page-content-wrapper {
        flex: 1;
        transition: all 0.3s ease;
        margin-left: 0;
        padding: 1rem;
    }
    /* Saat sidebar overlay aktif, bisa kasih overlay gelap */
    #overlay {
        position: fixed;
        top:0;
        left:0;
        width:100%;
        height:100%;
        background: rgba(0,0,0,0.3);
        display: none;
        z-index: 9988;
    }
    #overlay.active {
        display: block;
    }
</style>

</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="d-flex align-items-center">
                <!-- Hamburger Menu selalu tampil -->
                <button class="btn btn-outline-primary mr-2" id="menu-toggle">
                    <span class="navbar-toggler-icon">&#9776;</span>
                </button>
                <a href="{{ url('/') }}" class="text-blue-900 font-bold text-xl no-underline hover:no-underline">
                    Travel App
                </a>

            </div>

            <div class="space-x-4">
                @guest
                    <a href="{{ route('login') }}" class="text-blue-900 hover:text-blue-700">Login</a>
                    <a href="{{ route('register') }}" class="text-blue-900 hover:text-blue-700">Register</a>
                @else
                    <span class="text-blue-900 font-medium">Hi, {{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-blue-900 hover:text-blue-700">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>
    <div id="overlay"></div>

    <!-- WRAPPER -->
    <div class="d-flex flex-grow-1">

        <!-- SIDEBAR -->
        <div class="bg-white border-right collapsed" id="sidebar-wrapper">
            <div class="sidebar-heading font-bold px-4 py-3 border-b">Admin Menu</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('admin.jadwal.index') }}" class="list-group-item list-group-item-action bg-white">Dashboard</a>

                <!-- Dropdown Jadwal Travel -->
                <div class="list-group-item bg-white p-0">
                    <a href="#jadwalSubmenu" class="d-flex justify-content-between align-items-center list-group-item-action bg-white px-3 py-2"
                       data-toggle="collapse">
                        Jadwal Travel
                        <span class="caret">&#9660;</span>
                    </a>
                    <div class="collapse" id="jadwalSubmenu">
                        <a href="{{ route('admin.jadwal.index') }}" class="list-group-item list-group-item-action bg-white ps-4">Daftar Jadwal</a>
                        <a href="{{ route('admin.jadwal.create') }}" class="list-group-item list-group-item-action bg-white ps-4">Tambah Jadwal</a>
                    </div>
                </div>
                

                <!-- Dropdown Pemesanan -->
                <div class="list-group-item bg-white p-0">
                    <a href="#pemesananSubmenu" class="d-flex justify-content-between align-items-center list-group-item-action bg-white px-3 py-2"
                       data-toggle="collapse">
                        Pemesanan
                        <span class="caret">&#9660;</span>
                    </a>
                </div>
                <!-- Dropdown Laporan -->
                <div class="list-group-item bg-white p-0">
                    <a href="{{ route('admin.laporan.jumlah-penumpang') }}" class="list-group-item list-group-item-action bg-white">
                        Laporan Penumpang
                    </a>

                </div>

                <a href="{{ route('logout') }}" class="list-group-item list-group-item-action bg-white">Logout</a>
            </div>
        </div>

        <!-- PAGE CONTENT -->
        <div class="flex-grow-1 p-3" id="page-content-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- Bootstrap JS & dependencies -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Toggle sidebar untuk semua ukuran -->
    <script>
    $('#menu-toggle').click(function(){
        $('#sidebar-wrapper').toggleClass('active');
        $('#overlay').toggleClass('active');
    });
    // Klik overlay untuk menutup sidebar
    $('#overlay').click(function(){
        $('#sidebar-wrapper').removeClass('active');
        $(this).removeClass('active');
    });
</script>


    @yield('scripts')
</body>
</html>
