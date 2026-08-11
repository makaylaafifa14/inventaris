@extends('layouts.app')


@section('content')

<div class="container">


<h3>Detail Supplier</h3>



<table class="table">


<tr>

<th>Nama Supplier</th>

<td>
{{$supplier->nama_supplier}}
</td>

</tr>


<tr>

<th>Alamat</th>

<td>
{{$supplier->alamat}}
</td>

</tr>


<tr>

<th>Telepon</th>

<td>
{{$supplier->telepon}}
</td>

</tr>


<tr>

<th>Email</th>

<td>
{{$supplier->email}}
</td>

</tr>


</table>


<a href="{{route('supplier.index')}}"
class="btn btn-secondary">

Kembali

</a>


</div>


@endsection