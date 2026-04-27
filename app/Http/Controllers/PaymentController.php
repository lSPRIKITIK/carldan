<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index() 
    {
        
        $orders = \App\Models\Order::with(['client', 'product', 'payments'])->get();
        foreach ($orders as $order) {
            $price = $order->product->Price ?? 0;
            $order->total_amount = $order->Quantity * $price;
            $amountPaid = $order->payments->sum('totalAmount');
            $order->downpayment = $order->total_amount * 0.50; 
            $order->remaining_balance = $order->total_amount - $amountPaid; 
        }
        return view('payments.index', compact('orders'));
    }
    public function store(Request $request) 
    {
        // 1. Validate the incoming form data
        $request->validate([
            'orderID' => 'required|exists:orders,OrderID',
            'employeeID' => 'required|exists:employees,EmployeeID',
            'paymentType' => 'required|string',
            'paymentDate' => 'required|date',
            'totalAmount' => 'required|numeric|min:1',
        ]);

        // 2. Save it to the payments table
        \App\Models\Payment::create([
            'orderID' => $request->orderID,
            'employeeID' => $request->employeeID,
            'paymentType' => $request->paymentType,
            'paymentDate' => $request->paymentDate,
            'totalAmount' => $request->totalAmount,
        ]);

        // 3. Send the user back to the table with a success message
        return redirect()->route('payments.index')->with('success', 'Payment processed successfully!');
    }
    public function create(Request $request) 
    {
        // 1. Grab the order_id from the URL (if it exists)
        $orderId = $request->query('order_id');

        // 2. Find that specific order and the employees
        $order = \App\Models\Order::with(['client', 'product'])->findOrFail($orderId);
        $employees = \App\Models\Employee::all();

        // 3. Calculate the remaining 50% balance
        $price = $order->product->Price ?? 0;
        $totalAmount = $order->Quantity * $price;
        $remainingBalance = $totalAmount * 0.50;

        // 4. Send them to the payment form
        return view('payments.create', compact('order', 'employees', 'remainingBalance'));
    }
    public function show($id)
    {
        // Fetch the order with its client, product, and all related payments
        $order = \App\Models\Order::with(['client', 'product', 'payments.employee'])->findOrFail($id);

        // Calculate totals for the summary section
        $price = $order->product->Price ?? 0;
        $order->total_amount = $order->Quantity * $price;
        $order->amount_paid = $order->payments->sum('totalAmount');
        $order->remaining_balance = $order->total_amount - $order->amount_paid;

        return view('payments.show', compact('order'));
    }
}