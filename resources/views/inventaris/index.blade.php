@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3>Data Inventaris</h3>

        <a href="{{ route('inventaris.create') }}" class="btn btn-primary">
            + Tambah Inventaris
        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    <table class="table table-bordered table-striped">

        <thead class="table-dark">

            <tr>

                <th width="5%">No</th>

                <th>Nomor Aset</th>

                <th>Barang</th>

                <th>Ruangan</th>

                <th>Tanggal Masuk</th>

                <th>Jumlah</th>

                <th>Kondisi</th>

                <th>Status</th>

                <th width="18%">Aksi</th>

            </tr>

        </thead>

        <tbody>

        @forelse($inventaris as $item)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $item->nomor_aset }}</td>

                <td>

                    <strong>{{ $item->barang->nama_barang }}</strong>

                    <br>

                    <small class="text-muted">

                        {{ $item->barang->kode_barang }}

                    </small>

                </td>

                <td>

                    {{ $item->ruangan->nama_ruangan }}

                </td>

                <td>

                    {{ date('d-m-Y', strtotime($item->tanggal_masuk)) }}

                </td>

                <td>

                    {{ $item->jumlah }}

                </td>

                <td>

                    @if($item->kondisi == 'Baik')

                        <span class="badge bg-success">

                            {{ $item->kondisi }}

                        </span>

                    @elseif($item->kondisi == 'Rusak Ringan')

                        <span class="badge bg-warning text-dark">

                            {{ $item->kondisi }}

                        </span>

                    @else

                        <span class="badge bg-danger">

                            {{ $item->kondisi }}

                        </span>

                    @endif

                </td>

                <td>

                    @if($item->status == 'Tersedia')

                        <span class="badge bg-primary">

                            {{ $item->status }}

                        </span>

                    @elseif($item->status == 'Dipinjam')

                        <span class="badge bg-warning text-dark">

                            {{ $item->status }}

                        </span>

                    @else

                        <span class="badge bg-secondary">

                            {{ $item->status }}

                        </span>

                    @endif

                </td>

                <td>

                    <a href="{{ route('inventaris.show',$item->id) }}"
                       class="btn btn-info btn-sm">

                        Detail

                    </a>

                    <a href="{{ route('inventaris.edit',$item->id) }}"
                       class="btn btn-warning btn-sm">

                        Edit

                    </a>

                    <form action="{{ route('inventaris.destroy',$item->id) }}"
                          method="POST"
                          style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Yakin ingin menghapus data inventaris ini?')">

                            Hapus

                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="9" class="text-center">

                    Belum ada data inventaris.

                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection