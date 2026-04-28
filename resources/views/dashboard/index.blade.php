@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4" style="color: #1a202c;">Dashboard</h3>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-1 shadow-sm rounded-3 h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2 font-weight-normal text-uppercase" style="font-size: 0.8rem;">Total Revenue</h6>
                        <h3 class="mb-0 fw-bold" style="color: #1a202c;">₱{{ number_format($totalRevenue, 2) }}</h3>
                    </div>
                    <span class="text-primary">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-1 shadow-sm rounded-3 h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2 font-weight-normal text-uppercase" style="font-size: 0.8rem;">Sales</h6>
                        <h3 class="mb-0 fw-bold text-success">₱{{ number_format($totalCollected, 2) }}</h3>
                    </div>
                    <span class="text-success fs-4 fw-bold">₱</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-1 shadow-sm rounded-3 h-100">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-2 font-weight-normal text-uppercase" style="font-size: 0.8rem;">Pending</h6>
                        <h3 class="mb-0 fw-bold text-warning" style="color: #e67e22 !important;">₱{{ number_format($totalPending, 2) }}</h3>
                    </div>
                    <span class="text-warning fs-4 fw-bold" style="color: #e67e22 !important;">₱</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-1 shadow-sm rounded-3">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-4">Sales Records</h6>
            <div class="table-responsive">
                <table class="table table-borderless align-middle text-nowrap">
                    <thead style="border-bottom: 2px solid #f3f4f6;">
                        <tr class="text-muted" style="font-size: 0.85rem;">
                            <th class="fw-semibold pb-3">Order ID</th>
                            <th class="fw-semibold pb-3">Client</th>
                            <th class="fw-semibold pb-3">Product</th>
                            <th class="fw-semibold pb-3 text-end">Total</th>
                            <th class="fw-semibold pb-3 text-end">Collected</th>
                            <th class="fw-semibold pb-3 text-end">Balance</th>
                            <th class="fw-semibold pb-3 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($salesRecords as $record)
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td class="py-3">{{ $record->order_id }}</td>
                            <td class="py-3">{{ $record->client_name }}</td>
                            <td class="py-3">{{ $record->product_info }}</td>
                            <td class="py-3 text-end fw-bold">₱{{ number_format($record->total, 2) }}</td>
                            <td class="py-3 text-end text-success">₱{{ number_format($record->paid, 2) }}</td>
                            <td class="py-3 text-end" style="color: #e67e22;">₱{{ number_format($record->balance, 2) }}</td>
                            <td class="py-3 text-center">
                                @if($record->status == 'Paid')
                                    <span class="badge rounded-pill text-success" style="background-color: #d1e7dd;">Paid</span>
                                @else
                                    <span class="badge rounded-pill text-warning" style="background-color: #fff3cd; color: #856404 !important;">{{ $record->status }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection