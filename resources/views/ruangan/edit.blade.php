@extends('layouts.app')


@section('content')


<div class="container">


<h3>Edit Ruangan</h3>



<form
action="{{route('ruangan.update',$ruangan->id)}}"
method="POST">


@csrf

@method('PUT')



<label>
Nama Ruangan
</label>


<input
class="form-control"
name="nama_ruangan"
value="{{$ruangan->nama_ruangan}}">


<br>


<label>
Lokasi
</label>


<input
class="form-control"
name="lokasi"
value="{{$ruangan->lokasi}}">


<br>


<button class="btn btn-primary">

Update

</button>


</form>


</div>


@endsection