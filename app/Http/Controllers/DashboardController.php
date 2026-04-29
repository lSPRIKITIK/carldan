<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Fetch all orders with their relationships so we can do the math
        $orders = Order::with(['product', 'client', 'payments'])->get();

        $totalRevenue = 0;
        $totalCollected = 0;
        $salesRecords = [];

        // 2. Loop through every order to calculate totals and build the table
        foreach ($orders as $order) {
            // Get the total price for this specific order
            $orderTotal = $order->product ? $order->product->Price * $order->Quantity : 0;
            $totalRevenue += $orderTotal;

            // Get how much has already been paid for this order
            $orderPaid = $order->payments->sum('totalAmount');
            $totalCollected += $orderPaid;

            // Calculate the remaining balance
            $balance = $orderTotal - $orderPaid;
            $status = $balance <= 0 ? 'Paid' : 'Pending';

            // Build the data row for the Sales Records table
            $salesRecords[] = (object) [
                'order_id' => 'PO-' . str_pad($order->OrderID, 3, '0', STR_PAD_LEFT),
                'client_name' => $order->client ? $order->client->ClientFN . ' ' . $order->client->ClientLN : 'Unknown Client',
                'product_info' => $order->product ? $order->product->ProductName : 'Unknown Product',
                'total' => $orderTotal,
                'paid' => $orderPaid,
                'balance' => max(0, $balance),
                'status' => $status,
            ];
        }

        // 3. Calculate total pending money across the whole business
        $totalPending = $totalRevenue - $totalCollected;

        // 4. Send all the calculated variables to the Blade view
        return view('dashboard.index', compact('totalRevenue', 'totalCollected', 'totalPending', 'salesRecords'));
    }
}