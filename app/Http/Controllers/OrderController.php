<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items', 'payments')
            ->where('user_id', auth()->id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return response()->json(
            $query->paginate(10)
        );
    }
    
    public function show(Order $order)
    {
        return response()->json(
            $order->load('items', 'payments')
        );
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled',
        ]);

        $order->update($data);

        return response()->json($order);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_name' => 'required',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        $order = Order::create([
            'user_id' => auth()->id(),
            'status' => 'pending',
            'total' => 0,
        ]);

        $total = 0;

        foreach ($data['items'] as $item) {
            $order->items()->create($item);
            $total += $item['quantity'] * $item['price'];
        }

        $order->update(['total' => $total]);

        return response()->json($order->load('items'), 201);
    }

    public function destroy(Order $order)
    {
        if ($order->payments()->exists()) {
            return response()->json([
                'message' => 'Order cannot be deleted with payments'
            ], 422);
        }

        $order->delete();
        return response()->json(null, 204);
    }


}
