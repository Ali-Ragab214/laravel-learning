@extends('app')

@section('title', 'Orders')

@section('content')
    <div class="container mt-5">
        <h1 class="mb-4">Orders</h1>

        @foreach ($orders as $order)
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Order #{{ $order->id }}</h5>
                    <p><strong>Customer:</strong> {{ $order->customer_name }}</p>
                    <p><strong>Total Price:</strong> ${{ $order->total_price }}</p>
                    <p><strong>Status:</strong> <span class="badge bg-info">{{ ucfirst($order->status) }}</span></p>

                    <h6 class="mt-3">Items:</h6>
                    @foreach ($order->items as $item)
                        <div class="ms-3 mb-2">
                            <p><strong>{{ $item->product_name }}</strong> - Qty: {{ $item->quantity }} - Price:
                                ${{ $item->price }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="mt-4">
            @if (count($orders) > 0)
                {{ $orders->links() }}
            @else
                <p class="alert alert-info">No orders found</p>
            @endif
        </div>
    </div>
@endsection
