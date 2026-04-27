@extends('layouts.app')

@section('content')
<div class="container-fluid py-4" style="background-color: #f8fafc; min-height: 100vh;">
    
    <div class="card border-0 shadow-sm rounded-3 p-4 mx-auto" style="background-color: #ffffff;">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0" style="color: #1a202c;">Payments Management</h4>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle text-nowrap mb-0" style="border-color: #e2e8f0;">
                
                <thead style="background-color: #f1f5f9; color: #1a202c;">
                    <tr>
                        <th class="fw-semibold py-3 px-3">Order ID</th>
                        <th class="fw-semibold py-3 px-3">Client Name</th>
                        <th class="fw-semibold py-3 px-3">Product</th>
                        <th class="fw-semibold py-3 px-3 text-end">Total Amount</th>
                        <th class="fw-semibold py-3 px-3 text-end">Downpayment (50%)</th>
                        <th class="fw-semibold py-3 px-3 text-end">Remaining Balance</th>
                        <th class="fw-semibold py-3 px-3 text-center">Actions</th>
                    </tr>
                </thead>
                
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td class="px-3 py-3">PO-{{ str_pad($order->OrderID, 3, '0', STR_PAD_LEFT) }}</td>
                        
                        <td class="px-3 py-3">{{ $order->client->ClientFN ?? '' }} {{ $order->client->ClientLN ?? '' }}</td>
                        
                        <td class="px-3 py-3">{{ $order->product->ProductName ?? 'N/A' }}</td>
                        
                        <td class="px-3 py-3 text-end fw-bold">₱{{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-3 py-3 text-end fw-bold">₱{{ number_format($order->downpayment, 2) }}</td>
                        <td class="px-3 py-3 text-center fw-bold {{ $order->remaining_balance <= 0 ? 'text-success' : '' }}" 
                            style="{{ $order->remaining_balance > 0 ? 'color: #e67e22;' : '' }}">
                            ₱{{ number_format($order->remaining_balance, 2) }}
                        </td>
                        
                        <td class="px-3 py-3 text-center">
                            <a href="{{ route('payments.show', $order->OrderID) }}" class="text-primary text-decoration-none me-3" style="font-size: 0.9rem;">View</a>
                            @if($order->remaining_balance > 0)
                                <a href="{{ route('payments.create', ['order_id' => $order->OrderID]) }}" class="text-success text-decoration-none" style="font-size: 0.9rem;">Pay Balance</a>
                            @else
                                <span class="text-muted fw-semibold" style="font-size: 0.9rem;">Paid</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
    </div>
</div>
@endsection