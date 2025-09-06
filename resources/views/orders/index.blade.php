@extends('layouts.app')

@section('title', 'Orders')

@section('content')
<h1>Orders</h1>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Customer Name</th>
            <th>Table Number</th>
            <th>Total Price</th>
            <th>Details</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->customer_name }}</td>
            <td>{{ $order->table_number }}</td>
            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
            <td><a href="{{ route('orders.show', $order) }}" class="btn btn-info btn-sm">View</a></td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
