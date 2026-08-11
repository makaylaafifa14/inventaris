@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header bg-info text-white">

            <h4 class="mb-0">
                Detail Riwayat Aktivitas
            </h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="25%">Tanggal</th>

                    <td>

                        {{ \Carbon\Carbon::parse($riwayat->tanggal)->format('d-m-Y H:i:s') }}

                    </td>

                </tr>

                <tr>

                    <th>Aktivitas</th>

                    <td>

                        @if($riwayat->aktivitas == 'Barang Masuk')

                            <span class="badge bg-success">

                                {{ $riwayat->aktivitas }}

                            </span>

                        @elseif($riwayat->aktivitas == 'Perubahan Data')

                            <span class="badge bg-warning text-dark">

                                {{ $riwayat->aktivitas }}

                            </span>

                        @elseif($riwayat->aktivitas == 'Penghapusan')

                            <span class="badge bg-danger">

                                {{ $riwayat->aktivitas }}

                            </span>

                        @else

                            <span class="badge bg-primary">

                                {{ $riwayat->aktivitas }}

                            </span>

                        @endif

                    </td>

                </tr>

                <tr>

                    <th>Nomor Aset</th>

                    <td>

                        {{ optional($riwayat->inventaris)->nomor_aset }}

                    </td>

                </tr>

                <tr>

                    <th>Kode Barang</th>

                    <td>

                        {{ optional(optional($riwayat->inventaris)->barang)->kode_barang }}

                    </td>

                </tr>

                <tr>

                    <th>Nama Barang</th>

                    <td>

                        {{ optional(optional($riwayat->inventaris)->barang)->nama_barang }}

                    </td>

                </tr>

                <tr>

                    <th>Ruangan</th>

                    <td>

                        {{ optional(optional($riwayat->inventaris)->ruangan)->nama_ruangan }}

                    </td>

                </tr>

                <tr>

                    <th>Lokasi</th>

                    <td>

                        {{ optional(optional($riwayat->inventaris)->ruangan)->lokasi }}

                    </td>

                </tr>

                <tr>

                    <th>User</th>

                    <td>

                        {{ optional($riwayat->user)->name }}

                    </td>

                </tr>

                <tr>

                    <th>Keterangan</th>

                    <td>

                        {{ $riwayat->keterangan }}

                    </td>

                </tr>

            </table>

            <a href="{{ route('riwayat.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </div>

</div>

@endsection