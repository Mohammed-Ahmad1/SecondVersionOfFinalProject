<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Category;
use App\Models\Book; 
use App\Models\Coupon;
use App\Models\Author; // 👈 Add this import
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();
        $totalBooks = Book::count();
        $totalOrders = Order::count();
        $completedOrders = Order::where('order_status', 'delivered')->count();

        $totalRevenue = Order::whereHas('payments', function ($query) {
            $query->where('payment_status', 'paid'); 
        })->sum('total_amount');

        $pendingOrders = Order::where('order_status', 'pending')->count();
        $canceledOrders = Order::where('order_status', 'cancelled')->count();
        $lowStockBooks = Book::whereBetween('stock_quantity', [1, 10])->count();
        $outOfStock = Book::where('stock_quantity', 0)->count();
        $activeCategories = Category::count();

        // 🔥 Author Statistic 🔥
        $totalAuthors = Author::count(); // 👈 Added

        // 🔥 COUPON STATISTICS 🔥
        $activeCoupons = Coupon::where('is_active', true)
                             ->where(function($query) {
                                 $query->whereNull('expires_at')
                                       ->orWhere('expires_at', '>', now());
                             })
                             ->count();

        $usedCoupons = Coupon::where('used_count', '>', 0)->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'verifiedUsers',
            'totalBooks',
            'totalOrders',
            'completedOrders',
            'totalRevenue',
            'pendingOrders',
            'canceledOrders',
            'lowStockBooks',
            'outOfStock',
            'activeCategories',
            'activeCoupons',
            'usedCoupons',
            'totalAuthors' // 👈 Pass to view
        ));
    }
}