<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $year = request('year', date('Y'));

        $summary = Order::whereYear('created_at', $year)
            ->selectRaw("
        COUNT(*) as total_order,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as order_pending,
        SUM(CASE WHEN status = 'settlement' THEN 1 ELSE 0 END) as order_settlement,
        SUM(CASE WHEN status = 'cooked' THEN 1 ELSE 0 END) as order_cooked")
            ->first();

        $total_order = $summary->total_order;
        $order_pending = $summary->order_pending;
        $order_settlement = $summary->order_settlement;
        $order_cooked = $summary->order_cooked;
        return view('admin.dashboard.index', compact('order_pending', 'order_settlement', 'order_cooked', 'total_order', 'year'));
    }

    public function orders()
    {
        $year = request('year', date('Y'));

        $data = Order::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $months = [];

        for ($i = 1; $i <= 12; $i++) {
            $months[] = $data[$i] ?? 0;
        }

        return response()->json($months);
    }
}
