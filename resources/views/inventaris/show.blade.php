@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header bg-info text-white">

            <h4>Detail Inventaris</h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="25%">Nomor Aset</th>

                    <td>{{ $inventaris->nomor_aset }}</td>

                </tr>

                <tr>

                    <th>Kode Barang</th>

                    <td>{{ $inventaris->barang->kode_barang }}</td>

                </tr>

                <tr>

                    <th>Nama Barang</th>

                    <td>{{ $inventaris->barang->nama_barang }}</td>

                </tr>

                <tr>

                    <th>Kategori</th>

                    <td>{{ $inventaris->barang->kategori->nama_kategori }}</td>

                </tr>

                <tr>

                    <th>Supplier</th>

                    <td>{{ $inventaris->barang->supplier->nama_supplier }}</td>

                </tr>

                <tr>

                    <th>Merk</th>

                    <td>{{ $inventaris->barang->merk }}</td>

                </tr>

                <tr>

                    <th>Spesifikasi</th>

                    <td>{{ $inventaris->barang->spesifikasi }}</td>

                </tr>

                <tr>

                    <th>Harga</th>

                    <td>

                        Rp {{ number_format($inventaris->barang->harga,0,',','.') }}

                    </td>

                </tr>

                <tr>

                    <th>Satuan</th>

                    <td>{{ $inventaris->barang->satuan }}</td>

                </tr>

                <tr>

                    <th>Foto Barang</th>

                    <td>

                        @if($inventaris->barang->foto)

                            <img src="{{ asset('storage/barang/'.$inventaris->barang->foto) }}"
                                 width="180"
                                 class="img-thumbnail">

                        @else

                            <span class="text-muted">

                                Tidak ada foto

                            </span>

                        @endif

                    </td>

                </tr>

                <tr>

                    <th>Ruangan</th>

                    <td>{{ $inventaris->ruangan->nama_ruangan }}</td>

                </tr>

                <tr>

                    <th>Lokasi</th>

                    <td>{{ $inventaris->ruangan->lokasi }}</td>

                </tr>

                <tr>

                    <th>Tanggal Masuk</th>

                    <td>

                        {{ date('d-m-Y', strtotime($inventaris->tanggal_masuk)) }}

                    </td>

                </tr>

                <tr>

                    <th>Jumlah</th>

                    <td>{{ $inventaris->jumlah }}</td>

                </tr>

                <tr>

                    <th>Kondisi</th>

                    <td>

                        @if($inventaris->kondisi=='Baik')

                            <span class="badge bg-success">

                                Baik

                            </span>

                        @elseif($inventaris->kondisi=='Rusak Ringan')

                            <span class="badge bg-warning text-dark">

                                Rusak Ringan

                            </span>

                        @else

                            <span class="badge bg-danger">

                                Rusak Berat

                            </span>

                        @endif

                    </td>

                </tr>

                <tr>

                    <th>Status</th>

                    <td>

                        @if($inventaris->status=='Tersedia')

                            <span class="badge bg-primary">

                                Tersedia

                            </span>

                        @elseif($inventaris->status=='Dipinjam')

                            <span class="badge bg-warning text-dark">

                                Dipinjam

                            </span>

                        @else

                            <span class="badge bg-secondary">

                                Dihapus

                            </span>

                        @endif

                    </td>

                </tr>

                <tr>

                    <th>Dibuat</th>

                    <td>{{ $inventaris->created_at }}</td>

                </tr>

                <tr>

                    <th>Terakhir Diubah</th>

                    <td>{{ $inventaris->updated_at }}</td>

                </tr>

            </table>

            <a href="{{ route('inventaris.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

            <a href="{{ route('inventaris.edit',$inventaris->id) }}"
               class="btn btn-warning">

                Edit

            </a>

        </div>

    </div>

</div>

@endsection