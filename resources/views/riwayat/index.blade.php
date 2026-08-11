@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">
                Riwayat Aktivitas Inventaris
            </h4>

        </div>

        <div class="card-body">

            @if(session('success'))

                <div class="alert alert-success">

                    {{ session('success') }}

                </div>

            @endif

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">

                        <tr>

                            <th width="5%">No</th>

                            <th>Tanggal</th>

                            <th>Aktivitas</th>

                            <th>Nomor Aset</th>

                            <th>Barang</th>

                            <th>Ruangan</th>

                            <th>User</th>

                            <th>Keterangan</th>

                            <th width="10%">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse($riwayat as $r)

                        <tr>

                            <td>

                                {{ $loop->iteration }}

                            </td>

                            <td>

                                {{ \Carbon\Carbon::parse($r->tanggal)->format('d-m-Y H:i') }}

                            </td>

                            <td>

                                @if($r->aktivitas == 'Barang Masuk')

                                    <span class="badge bg-success">

                                        {{ $r->aktivitas }}

                                    </span>

                                @elseif($r->aktivitas == 'Perubahan Data')

                                    <span class="badge bg-warning text-dark">

                                        {{ $r->aktivitas }}

                                    </span>

                                @elseif($r->aktivitas == 'Penghapusan')

                                    <span class="badge bg-danger">

                                        {{ $r->aktivitas }}

                                    </span>

                                @else

                                    <span class="badge bg-info">

                                        {{ $r->aktivitas }}

                                    </span>

                                @endif

                            </td>

                            <td>

                                {{ optional($r->inventaris)->nomor_aset }}

                            </td>

                            <td>

                                {{ optional(optional($r->inventaris)->barang)->nama_barang }}

                            </td>

                            <td>

                                {{ optional(optional($r->inventaris)->ruangan)->nama_ruangan }}

                            </td>

                            <td>

                                {{ optional($r->user)->name }}

                            </td>

                            <td>

                                {{ $r->keterangan }}

                            </td>

                            <td>

                                <a href="{{ route('riwayat.show',$r->id) }}"
                                   class="btn btn-info btn-sm">

                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9" class="text-center">

                                Belum ada riwayat aktivitas.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection