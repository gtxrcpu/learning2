<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Refund;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentDashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', '30');
        $fromDate = now()->subDays((int) $period)->startOfDay();

        // ── Revenue cards ──
        $stats = [
            'revenue_today' => Order::paid()->whereDate('paid_at', today())->sum('final_amount'),
            'revenue_month' => Order::paid()->whereMonth('paid_at', now()->month)->sum('final_amount'),
            'revenue_all' => Order::paid()->sum('final_amount'),
            'orders_today' => Order::whereDate('created_at', today())->count(),
            'orders_pending' => Order::pending()->count(),
            'orders_paid' => Order::paid()->count(),
            'orders_failed' => Order::failed()->count(),
            'total_refunded' => Refund::where('status', 'approved')->sum('amount'),
            'new_enrollments' => CourseEnrollment::where('payment_status', 'paid')
                ->where('enrolled_at', '>=', $fromDate)->count(),
        ];

        // ── Revenue chart data (daily breakdown) ──
        $chartData = Order::paid()
            ->where('paid_at', '>=', $fromDate)
            ->select(
                DB::raw('DATE(paid_at) as date'),
                DB::raw('SUM(final_amount) as total'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $datesCollection = collect();
        $daysRange = (int) $period;
        for ($i = $daysRange - 1; $i >= 0; $i--) {
            $dateStr = now()->subDays($i)->format('Y-m-d');
            $datesCollection->put($dateStr, [
                'total' => isset($chartData[$dateStr]) ? $chartData[$dateStr]->total : 0,
                'count' => isset($chartData[$dateStr]) ? $chartData[$dateStr]->count : 0,
            ]);
        }

        $chartLabels = $datesCollection->keys();
        $chartRevenue = $datesCollection->pluck('total');
        $chartCounts = $datesCollection->pluck('count');

        // ── Top courses by revenue ──
        $topCourses = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'paid')
            ->where('order_items.orderable_type', 'App\Models\Tugas')
            ->select(
                'order_items.name',
                DB::raw('COUNT(*) as sales'),
                DB::raw('SUM(order_items.subtotal) as revenue')
            )
            ->groupBy('order_items.orderable_id', 'order_items.name')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        // ── Recent transactions ──
        $recentOrders = Order::with(['user', 'latestTransaction'])
            ->latest()
            ->limit(10)
            ->get();

        // ── Payment method breakdown ──
        $methodBreakdown = Order::paid()
            ->whereNotNull('payment_method')
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(final_amount) as total'))
            ->groupBy('payment_method')
            ->orderByDesc('count')
            ->get();

        return view('admin.payment-dashboard.index', compact(
            'stats',
            'chartLabels',
            'chartRevenue',
            'chartCounts',
            'topCourses',
            'recentOrders',
            'methodBreakdown',
            'period'
        ));
    }
}
