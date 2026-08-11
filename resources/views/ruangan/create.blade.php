@extends('layouts.app')


@section('content')

<div class="container">


<h3>Tambah Ruangan</h3>


<form action="{{route('ruangan.store')}}"
method="POST">


@csrf


<label>
Nama Ruangan
</label>


<input
class="form-control"
name="nama_ruangan">


<br>


<label>
Lokasi
</label>


<input
class="form-control"
name="lokasi">


<br>


<button class="btn btn-success">

Simpan

</button>


<a href="{{route('ruangan.index')}}"
class="btn btn-secondary">

Kembali

</a>


</form>


</div>


@endsection