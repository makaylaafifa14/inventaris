@extends('layouts.app')


@section('content')


<div class="container">


<h3>Detail Kategori</h3>



<table class="table">


<tr>

<th>Nama Kategori</th>

<td>
{{$kategori->nama_kategori}}
</td>

</tr>



<tr>

<th>Keterangan</th>

<td>
{{$kategori->keterangan}}
</td>

</tr>


</table>



<a href="{{route('kategori.index')}}"
class="btn btn-secondary">

Kembali

</a>



</div>


@endsection