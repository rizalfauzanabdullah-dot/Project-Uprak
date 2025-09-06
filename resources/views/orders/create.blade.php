@extends('layouts.app')

@section('title', 'Create Order')

@section('content')
<h1>Create Order</h1>

<form action="{{ route('orders.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="customer_name" class="form-label">Customer Name</label>
        <input type="text" class="form-control" id="customer_name" name="customer_name" required>
    </div>
    <div class="mb-3">
        <label for="table_number" class="form-label">Table Number</label>
        <input type="number" class="form-control" id="table_number" name="table_number" min="1" required>
    </div>

    <h4>Order Items</h4>
    <div id="order-items">
        <div class="order-item row mb-3">
            <div class="col-md-6">
                <label for="menus[0][id]" class="form-label">Menu</label>
                <select class="form-select" name="menus[0][id]" required>
                    <option value="">Select Menu</option>
                    @foreach($menus as $menu)
                        <option value="{{ $menu->id }}">{{ $menu->name }} - Rp {{ number_format($menu->price, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label for="menus[0][quantity]" class="form-label">Quantity</label>
                <input type="number" class="form-control" name="menus[0][quantity]" min="1" value="1" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-remove-item">Remove</button>
            </div>
        </div>
    </div>

    <button type="button" id="add-item" class="btn btn-secondary mb-3">Add Item</button>

    <button type="submit" class="btn btn-primary">Place Order</button>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
</form>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let itemIndex = 1;
        const menus = @json($menus);

        document.getElementById('add-item').addEventListener('click', function () {
            const orderItems = document.getElementById('order-items');
            const newItem = document.createElement('div');
            newItem.classList.add('order-item', 'row', 'mb-3');
            let options = '<option value="">Select Menu</option>';
            menus.forEach(menu => {
                options += `<option value="${menu.id}">${menu.name} - Rp ${menu.price.toLocaleString('id-ID')}</option>`;
            });
            newItem.innerHTML = `
                <div class="col-md-6">
                    <label for="menus[${itemIndex}][id]" class="form-label">Menu</label>
                    <select class="form-select" name="menus[${itemIndex}][id]" required>
                        ${options}
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="menus[${itemIndex}][quantity]" class="form-label">Quantity</label>
                    <input type="number" class="form-control" name="menus[${itemIndex}][quantity]" min="1" value="1" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-remove-item">Remove</button>
                </div>
            `;
            orderItems.appendChild(newItem);
            itemIndex++;
        });

        document.getElementById('order-items').addEventListener('click', function (e) {
            if (e.target.classList.contains('btn-remove-item')) {
                e.target.closest('.order-item').remove();
            }
        });
    });
</script>
@endsection
