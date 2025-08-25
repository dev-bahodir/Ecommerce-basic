<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    private $service;

    public function __construct(OrderService $service)
    {
        $this->middleware('auth:api');
        $this->service = $service;
    }

    public function store(StoreOrderRequest $request)
    {
        try {
            $order = $this->service->createOrder(Auth::user(), $request->items);
            return response()->json($order, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    public function index()
    {
        $orders = $this->service->userOrders(Auth::user());
        return response()->json($orders);
    }
}
