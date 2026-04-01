<form method="POST" action="{{ route('orders.store') }}"   >
    @csrf
    <label for="customer_name">Customer Name:</label>
    <input type="text" id="customer_name" name="customer_name" required>

    <label for="total_price">Total Price:</label>
    <input type="number" id="total_price" name="total_price" step="0.01" required>

    <label for="status">Status:</label>
    <select id="status" name="status" required>
        <option value="pending">Pending</option>
        <option value="completed">Completed</option>
        <option value="cancelled">Cancelled</option>
    </select>

    <button type="submit">Create Order</button>


</form>
