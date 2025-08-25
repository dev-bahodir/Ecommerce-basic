<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return Order::with('items.product', 'user')->latest()->get();
    }

    public function updateStatus(Request $request, Order $order){
        $data = $request->validate([
            'status' => 'required|in:pending,paid,cancelled'
        ]);

        $order->update(['status' => $data['status']]);
        return response()->json(['message' => 'Order status updated']);
    }
}
