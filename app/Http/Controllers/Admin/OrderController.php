<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'address'])->orderBy('created_at', 'desc');
        
        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('order_status', $request->status);
        }
        
        // Filter by date range
        if ($request->has('from_date') && $request->from_date !== '') {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        
        if ($request->has('to_date') && $request->to_date !== '') {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        $orders = $query->paginate(10);
        
        return view('admin.orders', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'address', 'orderItems.book.author', 'orderItems.book.category']);
        return view('admin.orders-show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'order_status' => 'required|in:pending,delivered,cancelled',
        ]);

        $order->update(['order_status' => $request->order_status]);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Order status updated successfully!');
    }
}