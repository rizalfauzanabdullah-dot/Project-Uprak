@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<h1>Order Details</h1>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">Customer: {{ $order->customer_name }}</h5>
        <p class="card-text">Table Number: {{ $order->table_number }}</p>
        <p class="card-text">Total Price: Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
        <p class="card-text">Created At: {{ $order->created_at->format('d-m-Y H:i') }}</p>
    </div>
</div>

<h3 class="mt-4">Order Items</h3>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Menu</th>
            <th>Quantity</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($order->orderItems as $item)
        <tr>
            <td>{{ $item->menu->name }}</td>
            <td>{{ $item->quantity }}</td>
            <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<a href="{{ route('orders.index') }}" class="btn btn-secondary">Back to Orders</a>
@endsection
