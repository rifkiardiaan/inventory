@extends('layouts.app')

@section('content')
<h2>Daftar Order</h2>
<table border="1" cellpadding="8" style="width:100%">
    <tr><th>ID</th><th>Produk</th><th>Jumlah</th><th>Total</th></tr>
    @foreach($orders as $o)
    <tr>
        <td>{{ $o['id'] }}</td>
        <td>{{ $o['product'] }}</td>
        <td>{{ $o['qty'] }}</td>
        <td>Rp {{ number_format($o['total'], 0, ',', '.') }}</td>
    </tr>
    @endforeach
</table>
@endsection
