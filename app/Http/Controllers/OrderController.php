<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    //to display all orders write
 public function index()
{

      //with to make eager loading for items relationship and paginate to show 6 orders per page
      //paginate method will automatically handle the pagination links and data for us
    $orders = Order::with('items')->paginate(6);
    return view('orders', compact('orders'));
            //if the user is not admin it will return 403 error and show unauthorized message



    //simple paginate is used when we don't need to show the total number of pages and we just want to show next and previous links
    // $orders = Order::with('items')->simplePaginate(6);
    // return view('orders', compact('orders'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create_order');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request)
    {
        $validatedData = $request->validated();
        Order::create($validatedData);
        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load('items'); // Load items relationship
        return view('show_order', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
