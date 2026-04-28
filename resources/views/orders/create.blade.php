@extends('layouts.app')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Create New Order</h2>

    <form action="{{ route('orders.store') }}" method="POST" class="flex flex-col gap-6 max-w-3xl">
        @csrf

        @if ($errors->any())
            <div class="rounded border border-red-300 bg-red-50 px-4 py-3 text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="p-5 border border-gray-200 rounded-lg bg-gray-50 shadow-sm">
            <h3 class="font-bold text-lg mb-4 border-b pb-2 text-gray-700">1. Client Information</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <div>
                    <label class="block font-bold mb-1 text-sm">First Name:</label>
                    <input type="text" name="ClientFN" value="{{ old('ClientFN') }}" required class="w-full border border-gray-300 p-2 rounded">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-sm">Middle Name (Optional):</label>
                    <input type="text" name="ClientMN" value="{{ old('ClientMN') }}" class="w-full border border-gray-300 p-2 rounded">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-sm">Last Name:</label>
                    <input type="text" name="ClientLN" value="{{ old('ClientLN') }}" required class="w-full border border-gray-300 p-2 rounded">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-bold mb-1 text-sm">Contact Number:</label>
                    <input type="text" name="ClientContact" value="{{ old('ClientContact') }}" required class="w-full border border-gray-300 p-2 rounded" placeholder="e.g. 09123456789">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold mb-1 text-sm">Street:</label>
                    <input type="text" name="Street" value="{{ old('Street') }}" required class="w-full border border-gray-300 p-2 rounded" placeholder="e.g. 123 Bolton St.">
                </div>
                <div>
                    <label class="block font-bold mb-1 text-sm">City:</label>
                    <input type="text" name="City" value="{{ old('City') }}" required class="w-full border border-gray-300 p-2 rounded" placeholder="e.g. Davao City">
                </div>
            </div>
        </div>

        <div class="p-5 border border-gray-200 rounded-lg bg-gray-50 shadow-sm">
            <h3 class="font-bold text-lg mb-4 border-b pb-2 text-gray-700">2. Order Details</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block font-bold mb-1 text-sm">Product:</label>
                    <select name="ProductID" required class="w-full border border-gray-300 p-2 rounded bg-white">
                        <option value="" disabled selected>Select a product...</option>
                        @foreach($products as $product)
                            <option value="{{ $product->ProductID }}" {{ old('ProductID') == $product->ProductID ? 'selected' : '' }}>
                                {{ $product->ProductName }} (Available: {{ $product->available_stock }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold mb-1 text-sm">Quantity:</label>
                    <input type="number" name="Quantity" min="1" value="{{ old('Quantity') }}" required class="w-full border border-gray-300 p-2 rounded">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold mb-1 text-sm">Assigned Employee:</label>
                    <select name="EmployeeID" required class="w-full border border-gray-300 p-2 rounded bg-white">
                        <option value="" disabled selected>Select an employee...</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->EmployeeID }}" {{ old('EmployeeID') == $employee->EmployeeID ? 'selected' : '' }}>
                                {{ $employee->EmployeeFN }} {{ $employee->EmployeeLN }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block font-bold mb-1 text-sm">Downpayment Method:</label>
                    <select name="paymentType" class="w-full border border-gray-300 p-2 rounded bg-white" required>
                        <option value="" disabled selected>Select payment method...</option>
                        <option value="Cash Payment" {{ old('paymentType') == 'Cash Payment' ? 'selected' : '' }}>Cash Payment</option>
                        <option value="Online Payment" {{ old('paymentType') == 'Online Payment' ? 'selected' : '' }}>Online Payment</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="mt-2">
            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold px-6 py-3 rounded-lg shadow">Save Order</button>
            <a href="{{ route('orders.index') }}" class="ml-4 text-gray-600 hover:underline">Cancel</a>
        </div>
    </form>
@endsection