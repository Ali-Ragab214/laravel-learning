@extends('app')

@section('title', 'Order #' . $order->id)

@section('content')
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h4>Order #{{ $order->id }}</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
                                <p><strong>Status:</strong> <span class="badge bg-info">{{ ucfirst($order->status) }}</span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Total Price:</strong> ${{ $order->total_price }}</p>
                            </div>
                        </div>

                        <hr>

                        <h5>Order Items</h5>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product_name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>${{ $item->price }}</td>
                                        <td>${{ $item->total ?? $item->quantity * $item->price }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No items in this order</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Back to Orders</a>
                    <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-primary">Edit</a>
                </div>
            </div>
        </div>
    </div>
@endsection
