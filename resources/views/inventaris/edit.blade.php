@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header bg-warning text-dark">

            <h4>Edit Inventaris</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('inventaris.update',$inventaris->id) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">
                        Nomor Aset
                    </label>

                    <input
                        type="text"
                        name="nomor_aset"
                        class="form-control @error('nomor_aset') is-invalid @enderror"
                        value="{{ old('nomor_aset',$inventaris->nomor_aset) }}">

                    @error('nomor_aset')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Barang
                    </label>

                    <select
                        name="barang_id"
                        class="form-control @error('barang_id') is-invalid @enderror">

                        @foreach($barang as $b)

                        <option
                            value="{{ $b->id }}"
                            {{ old('barang_id',$inventaris->barang_id)==$b->id ? 'selected' : '' }}>

                            {{ $b->kode_barang }} - {{ $b->nama_barang }}

                        </option>

                        @endforeach

                    </select>

                    @error('barang_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Ruangan
                    </label>

                    <select
                        name="ruangan_id"
                        class="form-control @error('ruangan_id') is-invalid @enderror">

                        @foreach($ruangan as $r)

                        <option
                            value="{{ $r->id }}"
                            {{ old('ruangan_id',$inventaris->ruangan_id)==$r->id ? 'selected' : '' }}>

                            {{ $r->nama_ruangan }}

                        </option>

                        @endforeach

                    </select>

                    @error('ruangan_id')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Tanggal Masuk
                    </label>

                    <input
                        type="date"
                        name="tanggal_masuk"
                        class="form-control"
                        value="{{ old('tanggal_masuk',$inventaris->tanggal_masuk) }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Jumlah
                    </label>

                    <input
                        type="number"
                        name="jumlah"
                        class="form-control"
                        value="{{ old('jumlah',$inventaris->jumlah) }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Kondisi
                    </label>

                    <select name="kondisi" class="form-control">

                        <option value="Baik"
                            {{ $inventaris->kondisi=='Baik'?'selected':'' }}>
                            Baik
                        </option>

                        <option value="Rusak Ringan"
                            {{ $inventaris->kondisi=='Rusak Ringan'?'selected':'' }}>
                            Rusak Ringan
                        </option>

                        <option value="Rusak Berat"
                            {{ $inventaris->kondisi=='Rusak Berat'?'selected':'' }}>
                            Rusak Berat
                        </option>

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Status
                    </label>

                    <select name="status" class="form-control">

                        <option value="Tersedia"
                            {{ $inventaris->status=='Tersedia'?'selected':'' }}>
                            Tersedia
                        </option>

                        <option value="Dipinjam"
                            {{ $inventaris->status=='Dipinjam'?'selected':'' }}>
                            Dipinjam
                        </option>

                        <option value="Dihapus"
                            {{ $inventaris->status=='Dihapus'?'selected':'' }}>
                            Dihapus
                        </option>

                    </select>

                </div>

                <button class="btn btn-primary">

                    Update

                </button>

                <a href="{{ route('inventaris.index') }}"
                   class="btn btn-secondary">

                    Kembali

                </a>

            </form>

        </div>

    </div>

</div>

@endsection