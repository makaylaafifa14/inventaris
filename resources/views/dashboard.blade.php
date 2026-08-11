@extends('layouts.main')

@section('content')

<div class="page-title">

    <h1>Dashboard</h1>

    <p>Selamat Datang di Sistem Inventaris Aset</p>

</div>

<!-- CARD -->

<div class="row">

    <div class="col-3">

        <div class="info-card">

            <div>

                <p>Total Barang</p>

                <h3>{{ $totalBarang }}</h3>

            </div>

            <div class="icon bg-blue">

                <i class="fas fa-box"></i>

            </div>

        </div>

    </div>

    <div class="col-3">

        <div class="info-card">

            <div>

                <p>Total Inventaris</p>

                <h3>{{ $totalInventaris }}</h3>

            </div>

            <div class="icon bg-green">

                <i class="fas fa-warehouse"></i>

            </div>

        </div>

    </div>

    <div class="col-3">

        <div class="info-card">

            <div>

                <p>Total Kategori</p>

                <h3>{{ $totalKategori }}</h3>

            </div>

            <div class="icon bg-orange">

                <i class="fas fa-tags"></i>

            </div>

        </div>

    </div>

    <div class="col-3">

        <div class="info-card">

            <div>

                <p>Total Supplier</p>

                <h3>{{ $totalSupplier }}</h3>

            </div>

            <div class="icon bg-red">

                <i class="fas fa-truck"></i>

            </div>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-3">

        <div class="info-card">

            <div>

                <p>Total Ruangan</p>

                <h3>{{ $totalRuangan }}</h3>

            </div>

            <div class="icon bg-blue">

                <i class="fas fa-building"></i>

            </div>

        </div>

    </div>

    <div class="col-3">

        <div class="info-card">

            <div>

                <p>Barang Baik</p>

                <h3>{{ $barangBaik }}</h3>

            </div>

            <div class="icon bg-green">

                <i class="fas fa-check"></i>

            </div>

        </div>

    </div>

    <div class="col-3">

        <div class="info-card">

            <div>

                <p>Rusak Ringan</p>

                <h3>{{ $barangRusakRingan }}</h3>

            </div>

            <div class="icon bg-orange">

                <i class="fas fa-tools"></i>

            </div>

        </div>

    </div>

    <div class="col-3">

        <div class="info-card">

            <div>

                <p>Rusak Berat</p>

                <h3>{{ $barangRusakBerat }}</h3>

            </div>

            <div class="icon bg-red">

                <i class="fas fa-times-circle"></i>

            </div>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-6">

        <div class="card">

            <div class="card-header">

                Grafik Kondisi Inventaris

            </div>

            <div class="card-body">

                <canvas id="inventarisChart" height="130"></canvas>

            </div>

        </div>

    </div>

    <div class="col-6">

        <div class="card">

            <div class="card-header">

                Status Inventaris

            </div>

            <div class="card-body">

                <table class="table">

                    <tr>

                        <td>Barang Tersedia</td>

                        <td>

                            <span class="badge badge-success">

                                {{ $barangTersedia }}

                            </span>

                        </td>

                    </tr>

                    <tr>

                        <td>Barang Dipinjam</td>

                        <td>

                            <span class="badge badge-warning">

                                {{ $barangDipinjam }}

                            </span>

                        </td>

                    </tr>

                    <tr>

                        <td>Total Inventaris</td>

                        <td>

                            <span class="badge badge-info">

                                {{ $totalInventaris }}

                            </span>

                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

<div class="card">

    <div class="card-header">

        Aktivitas Terbaru

    </div>

    <div class="card-body">

        <table class="table">

            <thead>

                <tr>

                    <th>Tanggal</th>

                    <th>Aktivitas</th>

                    <th>Barang</th>

                    <th>User</th>

                </tr>

            </thead>

            <tbody>

                @forelse($riwayat as $item)

                <tr>

                    <td>

                        {{ date('d-m-Y H:i',strtotime($item->tanggal)) }}

                    </td>

                    <td>

                        {{ $item->aktivitas }}

                    </td>

                    <td>

                        {{ optional($item->inventaris->barang)->nama_barang }}

                    </td>

                    <td>

                        {{ optional($item->user)->name }}

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="4" align="center">

                        Belum ada aktivitas.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection

@section('css')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('inventarisChart');

new Chart(ctx,{

    type:'doughnut',

    data:{

        labels:[
            'Baik',
            'Rusak Ringan',
            'Rusak Berat'
        ],

        datasets:[{

            data:[
                {{ $barangBaik }},
                {{ $barangRusakRingan }},
                {{ $barangRusakBerat }}
            ],

            backgroundColor:[
                '#22c55e',
                '#f59e0b',
                '#ef4444'
            ]

        }]

    },

    options:{

        responsive:true,

        plugins:{

            legend:{

                position:'bottom'

            }

        }

    }

});

</script>

@endsection