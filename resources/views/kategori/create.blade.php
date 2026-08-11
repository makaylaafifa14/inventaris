@extends('layouts.app')


@section('content')

<div class="container">


<h3>Tambah Kategori</h3>


<form action="{{route('kategori.store')}}"
method="POST">


@csrf



<label>
Nama Kategori
</label>


<input 
type="text"
name="nama_kategori"
class="form-control">



<br>


<label>
Keterangan
</label>


<textarea
name="keterangan"
class="form-control"></textarea>



<br>


<button class="btn btn-success">

Simpan

</button>


<a href="{{route('kategori.index')}}"
class="btn btn-secondary">

Kembali

</a>


</form>


</div>


@endsection