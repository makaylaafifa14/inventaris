@extends('layouts.app')


@section('content')

<div class="container">


<h3>Data Kategori</h3>


<a href="{{route('kategori.create')}}"
class="btn btn-primary mb-3">

Tambah Kategori

</a>



@if(session('success'))

<div class="alert alert-success">

{{session('success')}}

</div>

@endif




<table class="table table-bordered">


<tr>

<th>No</th>
<th>Nama Kategori</th>
<th>Keterangan</th>
<th>Aksi</th>

</tr>



@foreach($kategoris as $k)


<tr>


<td>{{$loop->iteration}}</td>


<td>{{$k->nama_kategori}}</td>


<td>{{$k->keterangan}}</td>


<td>


<a href="{{route('kategori.show',$k->id)}}"
class="btn btn-info btn-sm">

Detail

</a>



<a href="{{route('kategori.edit',$k->id)}}"
class="btn btn-warning btn-sm">

Edit

</a>



<form
action="{{route('kategori.destroy',$k->id)}}"
method="POST"
style="display:inline">


@csrf

@method('DELETE')


<button
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus data?')">

Hapus

</button>


</form>



</td>


</tr>


@endforeach


</table>


</div>


@endsection