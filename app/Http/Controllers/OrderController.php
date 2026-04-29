<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['client', 'employee', 'product.materials'])->get();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $clients = Client::all();
        $employees = Employee::all();
        $products = Product::with('materials')->get();
        return view('orders.create', compact('clients', 'employees', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ClientFN' => 'required|string|max:100',
            'ClientMN' => 'nullable|string|max:100',
            'ClientLN' => 'required|string|max:100',
            'ClientContact' => 'required|string|max:20',
            'Street' => 'required|string|max:100',
            'City' => 'required|string|max:100',
            'ProductID' => 'required|exists:products,ProductID',
            'Quantity' => 'required|integer|min:1',
            'EmployeeID' => 'required|exists:employees,EmployeeID',
            'paymentType' => 'required|string',
        ]);

        $fullAddress = $request->Street . ', ' . $request->City;
        
        $firstName = $request->ClientFN;
        if ($request->filled('ClientMN')) {
            $firstName .= ' ' . $request->ClientMN;
        }

        $client = \App\Models\Client::create([
            'ClientFN' => $firstName,
            'ClientLN' => $request->ClientLN,
            'ClientContact' => $request->ClientContact,
            'ClientAddress' => $fullAddress,
        ]);

        $product = \App\Models\Product::findOrFail($request->ProductID);
        
        if (!$product->canFulfillQuantity((int) $request->Quantity)) {
            return redirect()->back()->withInput()->withErrors([
                'Quantity' => "Only {$product->available_stock} unit(s) of {$product->ProductName} can be produced."
            ]);
        }

        $order = \App\Models\Order::create([
            'ClientID' => $client->ClientID,
            'ProductID' => $product->ProductID,
            'Quantity' => $request->Quantity,
            'EmployeeID' => $request->EmployeeID,
        ]);

        // Loop through every material this product needs and deduct the total amount
        foreach ($product->materials as $material) {
            $totalNeeded = $material->pivot->RequiredQuantity * $request->Quantity;
            $material->decrement('Stocks', $totalNeeded);
        }

        $totalAmount = $product->Price * $request->Quantity;
        $downpayment = $totalAmount / 2;

        \App\Models\Payment::create([
            'orderID' => $order->OrderID,
            'employeeID' => $request->EmployeeID,
            'paymentType' => $request->paymentType,
            'paymentDate' => \Carbon\Carbon::now(),
            'totalAmount' => $downpayment,
        ]);

        return redirect()->route('orders.index')->with('success', 'New Order created successfully!');
    }

    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $clients = Client::all();
        $employees = Employee::all();
        // Fixed: changed to 'materials'
        $products = Product::with('materials')->get();
        return view('orders.edit', compact('order', 'clients', 'employees', 'products'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'ClientID' => 'required|exists:clients,ClientID',
            'ProductID' => 'required|exists:products,ProductID',
            'Quantity' => 'required|integer|min:1',
            'EmployeeID' => 'required|exists:employees,EmployeeID',
        ]);

        $order = \App\Models\Order::findOrFail($id);
        $product = \App\Models\Product::with('materials')->findOrFail($request->ProductID);
        $quantityDifference = $request->Quantity - $order->Quantity;

        if ($quantityDifference > 0) {
            // They ordered MORE
            if (!$product->canFulfillQuantity($quantityDifference)) {
                return redirect()->back()->withInput()->withErrors([
                    'Quantity' => "Only {$product->available_stock} more unit(s) can be produced."
                ]);
            }
            // Fixed: Loop and deduct the extra materials needed
            foreach ($product->materials as $material) {
                $totalNeeded = $material->pivot->RequiredQuantity * $quantityDifference;
                $material->decrement('Stocks', $totalNeeded);
            }
        } elseif ($quantityDifference < 0) {
            // They ordered LESS, so return unused materials to inventory
            foreach ($product->materials as $material) {
                $totalReturned = $material->pivot->RequiredQuantity * abs($quantityDifference);
                $material->increment('Stocks', $totalReturned);
            }
        }
        
        $order->update($validated);

        return redirect()->route('orders.index')->with('success', 'Order updated successfully, and inventory has been adjusted!');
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