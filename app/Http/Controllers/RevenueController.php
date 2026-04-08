<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\DB;

class RevenueController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('status', 'success')->sum('amount');
        $monthlyRevenue = Order::where('status', 'success')->whereMonth('created_at', now()->month)->sum('amount');
        $revenueByType = Order::where('status', 'success')
            ->select('type', DB::raw('sum(amount) as total'))
            ->groupBy('type')->pluck('total', 'type');
        $recentOrders = Order::with('user')->where('status', 'success')->latest()->paginate(10);

        // View: resources/views/admin/revenue.blade.php
        return view('admin.revenue', compact('totalRevenue', 'monthlyRevenue', 'revenueByType', 'recentOrders'));
    }
}