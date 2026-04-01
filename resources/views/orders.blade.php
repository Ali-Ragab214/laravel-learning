@foreach ($orders as $order)
    <div class="order">
        <h2>Order #{{ $order->id }}</h2>
        <p>Customer: {{ $order->customer_name }}</p>
        <p>Total Price: ${{ number_format($order->total_price, 2) }}</p>
        <p>Status: {{ ucfirst($order->status) }}</p>

        <h3>Items:</h3>
        <ul>
            @foreach ($order->items as $item)
                <li>{{ $item->product_name }} - Quantity: {{ $item->quantity }} - Price: ${{ number_format($item->price, 2) }} - Total: ${{ number_format($item->total, 2) }}</li>
            @endforeach
        </ul>
    </div>  
@endforeach
