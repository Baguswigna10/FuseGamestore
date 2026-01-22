<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Game;
use App\Models\GameItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_id' => 'required|exists:games,id',
            'game_item_id' => 'required|exists:game_items,id',
            'game_user_id' => 'required|string',
            'game_server' => 'nullable|string',
            'customer_email' => 'required|email',
            'customer_name' => 'nullable|string',
            'customer_phone' => 'nullable|string',
            'payment_method' => 'required|string',
        ]);

        $gameItem = GameItem::findOrFail($validated['game_item_id']);

        $order = Order::create([
            'user_id' => Auth::id(), // null jika guest
            'game_id' => $validated['game_id'],
            'game_item_id' => $validated['game_item_id'],
            'game_user_id' => $validated['game_user_id'],
            'game_server' => $validated['game_server'] ?? null,
            'customer_email' => $validated['customer_email'],
            'customer_name' => $validated['customer_name'] ?? null,
            'customer_phone' => $validated['customer_phone'] ?? null,
            'amount' => $gameItem->price,
            'payment_method' => $validated['payment_method'],
            'status' => 'pending',
        ]);

        return redirect()->route('orders.success', $order->order_number)
            ->with('success', 'Order berhasil dibuat!');
    }

    public function success($orderNumber)
    {
        $order = Order::with(['game', 'gameItem'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('orders.success', compact('order'));
    }
}
