<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->query('status');

        $ordersQuery = Order::with(['user', 'items'])->latest();

        if ($statusFilter && $statusFilter !== 'All') {
            $ordersQuery->where('status', $statusFilter);
        }

        $orders = $ordersQuery->paginate(10)->withQueryString();

        // Dashboard KPI metrics
        $totalRevenue = Order::where('status', '!=', 'Cancelled')->sum('total_amount');
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'Pending')->count();
        $totalCustomers = User::where('role', 'customer')->count();

        return view('admin.dashboard', compact(
            'orders',
            'totalRevenue',
            'totalOrders',
            'pendingOrders',
            'totalCustomers',
            'statusFilter'
        ));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Processing,Shipped,Completed,Cancelled',
        ]);

        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', "Order #{$order->id} updated to {$validated['status']}.");
    }
}