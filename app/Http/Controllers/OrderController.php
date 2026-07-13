<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\OrderItem;



class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
{
    $orders = Order::with('customer')
        ->latest()
        ->paginate(10);

    return view('sales.orders.index', compact('orders'));
}
    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $customers = Customer::where('status', true)->get();
    $products = Product::where('status', true)->get();

    return view('sales.orders.create', compact('customers', 'products'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'products' => 'required|array|min:1',
        'products.*' => 'required|exists:products,id',
        'quantities' => 'required|array|min:1',
        'quantities.*' => 'required|integer|min:1',
    ]);

    DB::beginTransaction();

    try {

        $subtotal = 0;

        // Calculate subtotal
        foreach ($request->products as $index => $productId) {

            $product = Product::findOrFail($productId);

            $qty = $request->quantities[$index];

            if ($product->quantity < $qty) {
                throw new \Exception(
                    "Insufficient stock for {$product->name}"
                );
            }

            $subtotal += $product->price * $qty;
        }

        $discount = 0;
        $tax = 0;
        $shipping = 0;

        $grandTotal = $subtotal - $discount + $tax + $shipping;

        // Create Order
        $order = Order::create([

            'order_number' => 'ORD-' . now()->format('YmdHis'),

            'customer_id' => $request->customer_id,

            'subtotal' => $subtotal,

            'discount' => $discount,

            'tax' => $tax,

            'shipping' => $shipping,

            'grand_total' => $grandTotal,

            'payment_method' => 'Cash',

            'payment_status' => 'Pending',

            'order_status' => 'Pending',

            'notes' => null,
        ]);

        // Save Order Items
        foreach ($request->products as $index => $productId) {

            $product = Product::findOrFail($productId);

            $qty = $request->quantities[$index];

            OrderItem::create([

                'order_id' => $order->id,

                'product_id' => $product->id,

                'price' => $product->price,

                'quantity' => $qty,

                'subtotal' => $product->price * $qty,
            ]);

            // Reduce Product Stock
            $product->quantity -= $qty;
            $product->save();
        }

        DB::commit();

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order Created Successfully.');

    } catch (\Exception $e) {

        DB::rollBack();

        return back()
            ->withInput()
            ->with('error', $e->getMessage());
    }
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
    public function destroy(string $id)
    {
        //
    }
}
