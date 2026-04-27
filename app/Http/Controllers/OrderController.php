<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['client', 'employee', 'product.material'])->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $clients = Client::all();
        $employees = Employee::all();
        $products = Product::with('material')->get();
        return view('orders.create', compact('clients', 'employees', 'products'));
    }

    public function store(Request $request)
    {
        // 1. Validate the incoming order data AND the new payment type
        $request->validate([
            'EmployeeID' => 'required',
            'ProductID' => 'required',
            'ClientID' => 'required',
            'Quantity' => 'required|integer|min:1',
            'paymentType' => 'required|string', 
        ]);

        // 2. Create the Order
        $order = \App\Models\Order::create([
            'EmployeeID' => $request->EmployeeID,
            'ProductID' => $request->ProductID,
            'ClientID' => $request->ClientID,
            'Quantity' => $request->Quantity,
        ]);

        // 3. Calculate the 50% Downpayment Amount
        $product = \App\Models\Product::find($request->ProductID);
        $totalAmount = $product->Price * $request->Quantity;
        $downpaymentAmount = $totalAmount * 0.50;

        // 4. AUTOMATICALLY create the payment record using the method they selected
        \App\Models\Payment::create([
            'orderID' => $order->OrderID,
            'employeeID' => $request->EmployeeID,
            'paymentType' => $request->paymentType,
            'paymentDate' => now(), 
            'totalAmount' => $downpaymentAmount,
        ]);

        // 5. Redirect back to your orders page
        return redirect()->route('orders.index')->with('success', 'Order created and 50% downpayment recorded successfully!');
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $clients = Client::all();
        $employees = Employee::all();
        $products = Product::with('material')->get();
        return view('orders.edit', compact('order', 'clients', 'employees', 'products'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'ClientID' => 'required|exists:clients,ClientID',
            'EmployeeID' => 'required|exists:employees,EmployeeID',
            'ProductID' => 'required|exists:products,ProductID',
            'Quantity' => 'required|integer|min:1',
        ]);

        $product = Product::with('material')->findOrFail($validated['ProductID']);

        if (! $product->canFulfillQuantity((int) $validated['Quantity'])) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors([
                    'Quantity' => "Only {$product->available_stock} unit(s) of {$product->ProductName} can be produced from current material stocks.",
                ]);
        }

        $order = Order::findOrFail($id);
        $order->update($validated);

        return redirect()->route('orders.index')->with('success', 'Order updated successfully!');
    }

    public function destroy($id)
    {
        try {
            $order = Order::findOrFail($id);
            $order->delete();

            return redirect()->route('orders.index')->with('success', 'Order deleted successfully!');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == '23000') {
                return redirect()->route('orders.index')->with('error', 'Cannot delete this order because it is already linked to a Production record. Please delete the Production record first.');
            }

            return redirect()->route('orders.index')->with('error', 'An error occurred while deleting the order.');
        }
    }
}
