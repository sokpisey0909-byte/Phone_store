<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout(Request $request)
    {
        $userId = $request->user()->id;

        $carts = Cart::with('phone')->where('user_id', $userId)->get();

        if ($carts->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty.'], 422);
        }

        $order = DB::transaction(function () use ($carts, $userId) {

            $total = $carts->sum(fn($cart) => $cart->phone->price * $cart->quantity);

            $order = Order::create([
                'user_id' => $userId,
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($carts as $cart) {

                OrderItem::create([
                    'order_id' => $order->id,
                    'phone_id' => $cart->phone_id,
                    'quantity' => $cart->quantity,
                    'price' => $cart->phone->price,
                ]);

                $cart->phone->decrement('stock', $cart->quantity);

                StockMovement::create([
                    'phone_id' => $cart->phone_id,
                    'type' => 'sale',
                    'quantity' => -$cart->quantity,
                    'note' => 'Order #' . $order->id,
                    'user_id' => $userId,
                ]);

                $cart->delete();
            }

            return $order;
        });

        return response()->json($order->load('items.phone'), 201);
    }

    public function index(Request $request)
    {
        $orders = Order::with('items.phone')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($orders);
    }

    public function show(Request $request, $id)
    {
        $order = Order::with('items.phone')
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json($order);
    }
}