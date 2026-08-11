@extends('layouts.app')


@section('content')

<div class="container">


<h3>Data Ruangan</h3>



<a href="{{route('ruangan.create')}}"
class="btn btn-primary mb-3">

Tambah Ruangan

</a>



@if(session('success'))

<div class="alert alert-success">

{{session('success')}}

</div>

@endif




<table class="table table-bordered">


<tr>

<th>No</th>

<th>Nama Ruangan</th>

<th>Lokasi</th>

<th>Aksi</th>

</tr>



@foreach($ruangans as $r)


<tr>


<td>
{{$loop->iteration}}
</td>


<td>
{{$r->nama_ruangan}}
</td>


<td>
{{$r->lokasi}}
</td>


<td>


<a href="{{route('ruangan.show',$r->id)}}"
class="btn btn-info btn-sm">

Detail

</a>



<a href="{{route('ruangan.edit',$r->id)}}"
class="btn btn-warning btn-sm">

Edit

</a>



<form
action="{{route('ruangan.destroy',$r->id)}}"
method="POST"
style="display:inline">


@csrf

@method('DELETE')


<button
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus ruangan?')">

Hapus

</button>


</form>


</td>


</tr>


@endforeach


</table>


</div>


@endsection