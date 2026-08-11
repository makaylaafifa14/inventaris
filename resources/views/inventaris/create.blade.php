@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">

        <div class="card-header bg-primary text-white">

            <h4>Tambah Inventaris</h4>

        </div>

        <div class="card-body">

            <form action="{{ route('inventaris.store') }}" method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Nomor Aset
                    </label>

                    <input
                        type="text"
                        name="nomor_aset"
                        class="form-control @error('nomor_aset') is-invalid @enderror"
                        value="{{ old('nomor_aset') }}"
                        placeholder="Contoh : AST-0001">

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

                        <option value="">-- Pilih Barang --</option>

                        @foreach($barang as $b)

                        <option
                            value="{{ $b->id }}"
                            {{ old('barang_id')==$b->id ? 'selected' : '' }}>

                            {{ $b->kode_barang }} -
                            {{ $b->nama_barang }}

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

                        <option value="">-- Pilih Ruangan --</option>

                        @foreach($ruangan as $r)

                        <option
                            value="{{ $r->id }}"
                            {{ old('ruangan_id')==$r->id ? 'selected' : '' }}>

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
                        class="form-control @error('tanggal_masuk') is-invalid @enderror"
                        value="{{ old('tanggal_masuk') }}">

                    @error('tanggal_masuk')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror

                </div>



                <div class="mb-3">

                    <label class="form-label">
                        Jumlah
                    </label>

                    <input
                        type="number"
                        name="jumlah"
                        class="form-control @error('jumlah') is-invalid @enderror"
                        value="{{ old('jumlah') }}"
                        min="1">

                    @error('jumlah')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror

                </div>



                <div class="mb-3">

                    <label class="form-label">
                        Kondisi
                    </label>

                    <select
                        name="kondisi"
                        class="form-control @error('kondisi') is-invalid @enderror">

                        <option value="">-- Pilih Kondisi --</option>

                        <option value="Baik">Baik</option>

                        <option value="Rusak Ringan">Rusak Ringan</option>

                        <option value="Rusak Berat">Rusak Berat</option>

                    </select>

                    @error('kondisi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror

                </div>



                <div class="mb-3">

                    <label class="form-label">
                        Status
                    </label>

                    <select
                        name="status"
                        class="form-control @error('status') is-invalid @enderror">

                        <option value="">-- Pilih Status --</option>

                        <option value="Tersedia">Tersedia</option>

                        <option value="Dipinjam">Dipinjam</option>

                        <option value="Dihapus">Dihapus</option>

                    </select>

                    @error('status')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                    @enderror

                </div>



                <button type="submit" class="btn btn-success">

                    Simpan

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