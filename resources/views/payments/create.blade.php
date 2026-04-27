@extends('layouts.app')

@section('content')
<div class="container-fluid py-4" style="background-color: #f8fafc; min-height: 100vh;">
    
    <div class="card border-0 shadow-sm rounded-3 p-4 mx-auto" style="background-color: #ffffff; max-width: 600px;">
        
        <div class="mb-4">
            <h4 class="fw-bold mb-1" style="color: #1a202c;">Process Final Payment</h4>
            <p class="text-muted small">Record the remaining 50% balance upon delivery.</p>
        </div>

        <form action="{{ route('payments.store') }}" method="POST">
            @csrf 

            <input type="hidden" name="orderID" value="{{ $order->OrderID }}">

            <div class="mb-3">
                <label class="form-label fw-semibold text-muted small text-uppercase">Order Details</label>
                <input type="text" class="form-control bg-light" value="PO-{{ str_pad($order->OrderID, 3, '0', STR_PAD_LEFT) }} - {{ $order->client->ClientFN ?? '' }} {{ $order->client->ClientLN ?? '' }}" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-muted small text-uppercase">Processed By (Employee)</label>
                <select name="employeeID" class="form-select" required>
                    <option value="" disabled selected>Select your name...</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->EmployeeID }}">
                            {{ $employee->EmployeeFN }} {{ $employee->EmployeeLN }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-muted small text-uppercase">Payment Method</label>
                <select name="paymentType" class="form-select" required>
                    <option value="" disabled selected>Select Payment Method...</option>
                    <option value="Cash Payment">Cash Payment</option>
                    <option value="Online Payment">Online Payment</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold text-muted small text-uppercase">Payment Date</label>
                <input type="date" name="paymentDate" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold text-muted small text-uppercase">Final Balance Due (₱)</label>
                <input type="number" step="0.01" name="totalAmount" class="form-control bg-light text-danger fw-bold" value="{{ $remainingBalance }}" readonly>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('payments.index') }}" class="btn btn-light border">Cancel</a>
                <button type="submit" class="btn btn-success px-4" style="border: none;">Confirm Payment</button>
            </div>
        </form>

    </div>
</div>
@endsection