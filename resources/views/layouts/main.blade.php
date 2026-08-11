<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Inventaris Aset</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

    @yield('css')

</head>

<body>

<div class="wrapper">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">

            <i class="fas fa-boxes"></i>

            <h2>Inventaris</h2>

        </div>

        <ul>

            <li>

                <a href="{{ route('dashboard') }}">

                    <i class="fas fa-home"></i>

                    Dashboard

                </a>

            </li>

            <li>

                <a href="{{ route('kategori.index') }}">

                    <i class="fas fa-tags"></i>

                    Kategori

                </a>

            </li>

            <li>

                <a href="{{ route('supplier.index') }}">

                    <i class="fas fa-truck"></i>

                    Supplier

                </a>

            </li>

            <li>

                <a href="{{ route('ruangan.index') }}">

                    <i class="fas fa-building"></i>

                    Ruangan

                </a>

            </li>

            <li>

                <a href="{{ route('barang.index') }}">

                    <i class="fas fa-box"></i>

                    Barang

                </a>

            </li>

            <li>

                <a href="{{ route('inventaris.index') }}">

                    <i class="fas fa-warehouse"></i>

                    Inventaris

                </a>

            </li>

            <li>

                <a href="{{ route('riwayat.index') }}">

                    <i class="fas fa-history"></i>

                    Riwayat

                </a>

            </li>

        </ul>

    </aside>



    <!-- CONTENT -->

    <main class="content">

        <header class="navbar">

            <div>

                <h2>Sistem Inventaris Aset</h2>

                <p>SMK Informatika Utama</p>

            </div>

            <div class="profile">

                <i class="fas fa-user-circle"></i>

                <span>Administrator</span>

            </div>

        </header>

        <section class="page">

            @yield('content')

        </section>

    </main>

</div>

</body>

</html>