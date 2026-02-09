<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use App\Payments\PaymentGatewayFactory;

class PaymentController extends Controller
{
  public function index(Request $request)
  {
    $query = Payment::with('order')
      ->whereHas('order', function ($q) {
        $q->where('user_id', auth()->id());
      });

    if ($request->filled('order_id')) {
      $query->where('order_id', $request->order_id);
    }

    return response()->json(
      $query->paginate(10)
    );
  }
  
  public function store(Request $request)
  {
    $data = $request->validate([
      'order_id' => 'required|exists:orders,id',
      'payment_method' => 'required|string',
    ]);

    $order = Order::findOrFail($data['order_id']);

    if ($order->status !== 'confirmed') {
      return response()->json([
        'message' => 'Payments only allowed for confirmed orders'
      ], 422);
    }

    $gateway = PaymentGatewayFactory::make($data['payment_method']);
    $success = $gateway->process($order);

    $payment = Payment::create([
      'order_id' => $order->id,
      'payment_method' => $data['payment_method'],
      'status' => $success ? 'successful' : 'failed',
    ]);

    return response()->json($payment, 201);
  }
}
