@extends('layouts.app')

@section('content')
<div class="container-fluid py-4" style="background-color: #f8fafc; min-height: 100vh;">
    <div class="mx-auto" style="max-width: 900px;">
        
        <div class="mb-3 d-print-none">
            <a href="{{ route('payments.index') }}" class="btn btn-sm btn-light border shadow-sm px-3 py-2 fw-semibold text-muted">
                <span class="me-1">←</span> Back to Payments
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-3 mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: #1a202c;">Order PO-{{ str_pad($order->OrderID, 3, '0', STR_PAD_LEFT) }}</h4>
                        <p class="text-muted mb-0">{{ $order->client->ClientFN }} {{ $order->client->ClientLN }}</p>
                    </div>
                    <div class="text-end">
                        <span class="badge rounded-pill px-3 py-2 {{ $order->remaining_balance <= 0 ? 'bg-success' : 'bg-warning text-dark' }}">
                            {{ $order->remaining_balance <= 0 ? 'Fully Paid' : 'Balance Pending' }}
                        </span>
                    </div>
                </div>

                <hr class="my-4" style="border-color: #e2e8f0;">

                <div class="row">
                    <div class="col-md-4">
                        <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Product</small>
                        <p class="fw-bold mb-0">{{ $order->product->ProductName }}</p>
                        <p class="text-muted small">Qty: {{ $order->Quantity }}</p>
                    </div>
                    <div class="col-md-4 text-md-center">
                        <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Total Contract Price</small>
                        <p class="fw-bold mb-0 text-primary">₱{{ number_format($order->total_amount, 2) }}</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Current Balance</small>
                        <p class="fw-bold mb-0 {{ $order->remaining_balance <= 0 ? 'text-success' : 'text-danger' }}">
                            ₱{{ number_format(max(0, $order->remaining_balance), 2) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4">Payment History </h6>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr style="font-size: 0.8rem; color: #64748b;">
                                <th class="border-0 py-3">DATE</th>
                                <th class="border-0 py-3">METHOD / TYPE</th>
                                <th class="border-0 py-3">PROCESSED BY</th>
                                <th class="border-0 py-3 text-end">AMOUNT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->payments as $payment)
                            <tr>
                                <td class="py-3">{{ \Carbon\Carbon::parse($payment->paymentDate)->format('M d, Y') }}</td>
                                <td class="py-3">
                                    <span class="fw-semibold">{{ $payment->paymentType }}</span>
                                </td>
                                <td class="py-3 text-muted">
                                    {{ $payment->employee->EmployeeFN ?? 'System' }} {{ $payment->employee->EmployeeLN ?? '' }}
                                </td>
                                <td class="py-3 text-end fw-bold text-success">
                                    ₱{{ number_format($payment->totalAmount, 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="border-top: 2px solid #f1f5f9;">
                            <tr>
                                <td colspan="3" class="text-end py-3 fw-bold">Total Collected:</td>
                                <td class="text-end py-3 fw-bold text-primary" style="font-size: 1.1rem;">
                                    ₱{{ number_format($order->amount_paid, 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end gap-2 d-print-none">
            @if($order->remaining_balance > 0)
            <a href="{{ route('payments.create', ['order_id' => $order->OrderID]) }}" class="btn btn-success px-4">
                Process Payment
            </a>
            @endif
        </div>
    </div>
</div>
@endsection