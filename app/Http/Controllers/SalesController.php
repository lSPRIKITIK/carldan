<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    public function index()
    {
        // 1. Calculate Summary Stats
        // Total Revenue = Sum of (Quantity * Product Price)
        $totalRevenue = Order::join('products', 'orders.ProductID', '=', 'products.ProductID')
            ->sum(DB::raw('orders.Quantity * products.Price'));

        // Total Collected = Sum of all actual payments made
        $totalCollected = Payment::sum('totalAmount');

        // Total Pending = Revenue - Collected
        $totalPending = $totalRevenue - $totalCollected;

        // 2. Fetch Sales Records for the table
        $salesRecords = Order::with(['client', 'product', 'payments'])
            ->get()
            ->map(function ($order) {
                $totalPrice = $order->Quantity * $order->product->Price;
                $paidAmount = $order->payments->sum('totalAmount');
                $balance = $totalPrice - $paidAmount;

                // Determine Status based on payment progress
                $status = 'Pending';
                if ($paidAmount >= $totalPrice) {
                    $status = 'Paid';
                } elseif ($paidAmount > 0) {
                    $status = 'Partial';
                }

                return (object)[
                    'order_id' => 'PO-' . str_pad($order->OrderID, 3, '0', STR_PAD_LEFT),
                    'client_name' => $order->client->ClientFN . ' ' . $order->client->ClientLN,
                    'product_info' => $order->product->ProductName . ' × ' . $order->Quantity,
                    'total' => $totalPrice,
                    'paid' => $paidAmount,
                    'balance' => $balance,
                    'status' => $status
                ];
            });

        return view('dashboard.index', compact('totalRevenue', 'totalCollected', 'totalPending', 'salesRecords'));
    }
}