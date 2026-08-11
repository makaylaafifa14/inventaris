@extends('layouts.app')


@section('content')

<div class="container">


<h3>Data Supplier</h3>


<a href="{{route('supplier.create')}}"
class="btn btn-primary mb-3">

Tambah Supplier

</a>



@if(session('success'))

<div class="alert alert-success">

{{session('success')}}

</div>

@endif



<table class="table table-bordered">


<tr>

<th>No</th>
<th>Nama Supplier</th>
<th>Alamat</th>
<th>Telepon</th>
<th>Email</th>
<th>Aksi</th>

</tr>



@foreach($suppliers as $s)


<tr>


<td>
{{$loop->iteration}}
</td>


<td>
{{$s->nama_supplier}}
</td>


<td>
{{$s->alamat}}
</td>


<td>
{{$s->telepon}}
</td>


<td>
{{$s->email}}
</td>


<td>


<a href="{{route('supplier.show',$s->id)}}"
class="btn btn-info btn-sm">

Detail

</a>



<a href="{{route('supplier.edit',$s->id)}}"
class="btn btn-warning btn-sm">

Edit

</a>




<form action="{{route('supplier.destroy',$s->id)}}"
method="POST"
style="display:inline">


@csrf

@method('DELETE')


<button
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus supplier?')">

Hapus

</button>


</form>



</td>


</tr>


@endforeach


</table>


</div>


@endsection