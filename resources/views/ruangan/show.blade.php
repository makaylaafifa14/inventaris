@extends('layouts.app')


@section('content')

<div class="container">


<h3>Detail Ruangan</h3>



<table class="table">


<tr>

<th>Nama Ruangan</th>

<td>
{{$ruangan->nama_ruangan}}
</td>

</tr>



<tr>

<th>Lokasi</th>

<td>
{{$ruangan->lokasi}}
</td>

</tr>


</table>



<a href="{{route('ruangan.index')}}"
class="btn btn-secondary">

Kembali

</a>


</div>


@endsection