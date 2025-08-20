<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\OrderItem;


class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index(Request $request) {
        $orders = Order::with('customer', 'items.product')
            ->when($request->status, function ($query) use ($request) {
                if (in_array($request->status, ['pending', 'completed'])) {
                    $query->where('status', $request->status);
                }
            })
            ->when($request->customer_name, function ($query) use ($request) {
                $query->whereHas('customer', function ($q) use ($request) {
                    $q->where('name', 'like', "%{$request->customer_name}%");
                });
            })
            ->when($request->order_number, function ($query) use ($request) {
                $query->where('order_number', 'like', "%{$request->order_number}%");
            })
            ->paginate(10);
    
        return view('orders.index', compact('orders'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('quantity', '>', 0)->get();
        return view('orders.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'products' => 'required|array',
        'products.*.product_id' => 'required|exists:products,id',
        'products.*.quantity' => 'required|integer|min:1',
    ]);

    DB::transaction(function () use ($request) {
        $orderNumber = 'ORD-' . strtoupper(Str::random(10));

        $order = Order::create([
            'order_number' => $orderNumber,
            'customer_id' => $request->customer_id,
            'total_amount' => 0, // Will be updated later
            'status' => 'pending' // Default status
        ]);

        $totalAmount = 0;

        foreach ($request->products as $item) {
            $product = Product::find($item['product_id']);

            // Check if stock is available
            if ($product->quantity < $item['quantity']) {
                throw new \Exception("Not enough stock for {$product->name}");
            }

            // Use the price directly from the products table
            $subtotal = $product->price * $item['quantity'];
            $totalAmount += $subtotal;

            // Save Order Item
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->price, // Directly using stored price
            ]);

            // Reduce stock
            $product->decrement('quantity', $item['quantity']);
        }

        // Update Order Total Amount
        $order->update(['total_amount' => $totalAmount]);
    });

    return redirect()->route('orders.index')->with('success', 'Order placed successfully!');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $order = Order::findOrFail($id);

       
        OrderItem::where('order_id', $order->id)->delete();

       
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }
}
