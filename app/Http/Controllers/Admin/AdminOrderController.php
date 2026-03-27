<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Refund;
use App\Services\Payment\EnrollmentService;
use App\Services\Payment\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdminOrderController extends Controller
{
    public function __construct(
        private MidtransService $midtrans,
        private EnrollmentService $enrollment
    ) {
    }

    // ──────────────── Index ────────────────

    public function index(Request $request)
    {
        $query = Order::with(['user', 'items', 'latestTransaction'])->latest();

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($method = $request->get('method')) {
            $query->where('payment_method', $method);
        }

        if ($from = $request->get('date_from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->get('date_to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $orders = $query->paginate(20)->withQueryString();

        // Summary stats
        $stats = [
            'total_revenue' => Order::paid()->sum('final_amount'),
            'today_revenue' => Order::paid()->whereDate('paid_at', today())->sum('final_amount'),
            'pending_count' => Order::pending()->count(),
            'total_orders' => Order::count(),
        ];

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    // ──────────────── Show ────────────────

    public function show(string $orderCode)
    {
        $order = Order::with([
            'user',
            'items.orderable',
            'transactions',
            'refunds.admin',
        ])->where('order_code', $orderCode)->firstOrFail();

        return view('admin.orders.show', compact('order'));
    }

    // ──────────────── Refund ────────────────

    public function refund(Request $request, string $orderCode)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'reason' => 'required|string|max:500',
            'is_full_refund' => 'required|boolean',
        ]);

        $order = Order::where('order_code', $orderCode)->firstOrFail();

        if (!$order->is_paid) {
            return back()->with('error', 'Hanya order yang sudah lunas yang bisa direfund.');
        }

        $refundWindowDays = config('payment.refund_window_days', 7);
        if ($order->paid_at && now()->diffInDays($order->paid_at) > $refundWindowDays) {
            return back()->with('error', "Batas refund {$refundWindowDays} hari telah terlewat.");
        }

        $latestTx = $order->latestTransaction;
        if (!$latestTx?->transaction_id) {
            return back()->with('error', 'Tidak ada transaction ID dari Midtrans untuk refund.');
        }

        try {
            $refund = Refund::create([
                'order_id' => $order->id,
                'midtrans_transaction_id' => $latestTx->transaction_id,
                'amount' => $validated['amount'],
                'is_full_refund' => (bool) $validated['is_full_refund'],
                'reason' => $validated['reason'],
                'status' => 'pending',
                'admin_id' => Auth::id(),
            ]);

            $midtransResponse = $this->midtrans->requestRefund(
                $latestTx->transaction_id,
                $refund->refund_key,
                $validated['amount'],
                $validated['reason']
            );

            $refund->update([
                'status' => 'approved',
                'midtrans_response' => $midtransResponse,
                'processed_at' => now(),
            ]);

            // Update order status
            $newStatus = $validated['is_full_refund']
                ? Order::STATUS_REFUNDED
                : Order::STATUS_PARTIAL_REFUND;
            $order->update(['status' => $newStatus]);

            // Revoke enrollment if full refund
            if ($validated['is_full_refund']) {
                $this->enrollment->revokeFromRefund($refund);
            }

            return back()->with('success', 'Refund berhasil diproses: ' . $refund->formatted_amount);
        } catch (\Throwable $e) {
            Log::error('Refund failed', ['order' => $orderCode, 'error' => $e->getMessage()]);
            $refund?->update(['status' => 'failed']);
            return back()->with('error', 'Refund gagal: ' . $e->getMessage());
        }
    }

    // ──────────────── Manual Approval ────────────────

    public function approveManual(Request $request, string $orderCode)
    {
        $order = Order::where('order_code', $orderCode)
            ->whereIn('status', [Order::STATUS_Verifying, Order::STATUS_PENDING])
            ->firstOrFail();

        $adminName  = Auth::user()?->name ?? 'Admin #' . Auth::id();
        $adminNote  = $request->input('admin_note');
        $notesText  = "Disetujui manual oleh {$adminName} pada " . now()->format('d M Y H:i');
        if ($adminNote) {
            $notesText .= ". Catatan: {$adminNote}";
        }

        $order->update([
            'status'         => Order::STATUS_PAID,
            'paid_at'        => now(),
            'payment_method' => $order->payment_method ?? 'manual',
            'notes'          => $notesText,
        ]);

        $this->enrollment->enrollFromOrder($order);

        return back()->with('success', "Order {$orderCode} berhasil disetujui. Akses course diberikan kepada {$order->user->name}.");
    }

    // ──────────────── Export CSV ────────────────

    public function export(Request $request)
    {
        $query = Order::with(['user'])->latest();

        if ($from = $request->get('date_from'))
            $query->whereDate('created_at', '>=', $from);
        if ($to = $request->get('date_to'))
            $query->whereDate('created_at', '<=', $to);
        if ($status = $request->get('status'))
            $query->where('status', $status);

        $orders = $query->get();
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => 'attachment; filename="orders.csv"'];

        $cb = function () use ($orders) {
            $h = fopen('php://output', 'w');
            fputcsv($h, ['Order Code', 'Customer', 'Email', 'Amount (IDR)', 'Status', 'Method', 'Paid At', 'Created At']);
            foreach ($orders as $o) {
                fputcsv($h, [
                    $o->order_code,
                    $o->user->name,
                    $o->user->email,
                    number_format($o->final_amount, 0, '.', ''),
                    $o->status,
                    $o->payment_method ?? '-',
                    $o->paid_at?->format('Y-m-d H:i') ?? '-',
                    $o->created_at->format('Y-m-d H:i'),
                ]);
            }
            fclose($h);
        };

        return response()->stream($cb, 200, $headers);
    }
}
