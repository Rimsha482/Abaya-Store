<?php

namespace App\Http\Controllers;

use App\Models\Abaya;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // Admin panel: Display all customer orders
    public function index()
    {
        $orders = Order::with(['abaya', 'items', 'user'])->latest()->paginate(15);
        return view('orders.index', compact('orders'));
    }

    // Customer: Place (save) a quick direct order for a single abaya
    public function store(Request $request)
    {
        $request->validate([
            'abaya_id' => 'required|exists:abayas,id',
            'size' => 'required|string',
            'quantity' => 'nullable|integer|min:1',
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:25',
            'city' => 'nullable|string|max:100',
            'address' => 'required|string',
        ]);

        $abaya = Abaya::findOrFail($request->abaya_id);
        $quantity = max(1, (int) $request->input('quantity', 1));

        if ($abaya->stock < $quantity) {
            return back()->with('error', 'Insufficient stock available for this abaya.')->withInput();
        }

        $unitPrice = $abaya->effective_price;
        $subtotal = $unitPrice * $quantity;
        $shippingFee = $subtotal >= 5000 ? 0 : 250;
        $totalAmount = $subtotal + $shippingFee;

        $order = DB::transaction(function () use ($request, $abaya, $quantity, $unitPrice, $shippingFee, $totalAmount) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ALM-' . strtoupper(Str::random(6)),
                'abaya_id' => $abaya->id,
                'size' => $request->size,
                'customer_name' => $request->customer_name,
                'phone' => $request->phone,
                'city' => $request->city ?? 'Pakistan',
                'address' => $request->address,
                'payment_method' => 'COD',
                'shipping_fee' => $shippingFee,
                'total_amount' => $totalAmount,
                'status' => 'Pending',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'abaya_id' => $abaya->id,
                'abaya_title' => $abaya->title,
                'size' => $request->size,
                'quantity' => $quantity,
                'price' => $unitPrice,
                'subtotal' => $unitPrice * $quantity,
            ]);

            $abaya->decrement('stock', $quantity);

            return $order;
        });

        return redirect()->route('order.confirmation', $order->id)
            ->with('success', 'Thank you! Your order has been placed successfully. We will contact you soon.');
    }

    // Admin: Change the order status (Pending -> Confirmed -> Delivered -> Cancelled)
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:Pending,Confirmed,Shipped,Delivered,Cancelled',
        ]);

        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated successfully!');
    }
}
