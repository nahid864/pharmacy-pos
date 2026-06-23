@extends('admin.layouts.app')

@section('title', 'Sale — ' . $sale->invoice_no)

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1 class="m-0">Sale Summary</h1></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.sales.index') }}">Sales</a></li>
                    <li class="breadcrumb-item active">{{ $sale->invoice_no }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

    <div class="row justify-content-center">
        <div class="col-lg-9">

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-file-invoice mr-1"></i> {{ $sale->invoice_no }}
                    </h3>
                    <div>
                        <a href="{{ route('admin.sales.invoice', $sale->id) }}" target="_blank"
                           class="btn btn-sm btn-primary">
                            <i class="fas fa-print mr-1"></i> Print Invoice
                        </a>
                        <a href="{{ route('admin.sales.index') }}" class="btn btn-sm btn-secondary ml-1">
                            <i class="fas fa-list mr-1"></i> All Sales
                        </a>
                    </div>
                </div>

                <div class="card-body">

                    {{-- Shop + Sale Info --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="font-weight-bold">{{ $shop['name'] }}</h5>
                            @if($shop['address'])<div class="text-muted small">{{ $shop['address'] }}</div>@endif
                            @if($shop['phone'])<div class="text-muted small"><i class="fas fa-phone fa-xs mr-1"></i>{{ $shop['phone'] }}</div>@endif
                            @if($shop['email'])<div class="text-muted small"><i class="fas fa-envelope fa-xs mr-1"></i>{{ $shop['email'] }}</div>@endif
                        </div>
                        <div class="col-md-6 text-md-right">
                            <table class="ml-auto" style="font-size:.92rem">
                                <tr><td class="text-muted pr-3">Invoice No</td><td><strong>{{ $sale->invoice_no }}</strong></td></tr>
                                <tr><td class="text-muted pr-3">Date</td><td>{{ $sale->created_at->format('d M Y, h:i A') }}</td></tr>
                                <tr><td class="text-muted pr-3">Served by</td>
                                    <td>{{ $sale->creator ? $sale->creator->first_name . ' ' . $sale->creator->last_name : '—' }}</td></tr>
                                @if($sale->payment_method)
                                <tr><td class="text-muted pr-3">Payment</td><td>{{ ucfirst($sale->payment_method) }}</td></tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    {{-- Customer --}}
                    @if($sale->customer_name || $sale->customer_mobile)
                    <div class="mb-3 p-3 bg-light rounded">
                        <strong>Customer:</strong>
                        {{ $sale->customer_name ?: '—' }}
                        @if($sale->customer_mobile)
                            &nbsp;|&nbsp; <i class="fas fa-phone fa-xs"></i> {{ $sale->customer_mobile }}
                        @endif
                    </div>
                    @endif

                    {{-- Items Table --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="thead-light">
                                <tr>
                                    <th>#</th>
                                    <th>Product</th>
                                    <th>SKU</th>
                                    <th class="text-right">Unit Price</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-right">Line Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sale->items as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->product_name }}</td>
                                    <td class="text-muted">{{ $item->sku ?: '—' }}</td>
                                    <td class="text-right">৳ {{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-right font-weight-bold">৳ {{ number_format($item->line_total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Totals --}}
                    <div class="row justify-content-end">
                        <div class="col-md-5">
                            <table class="table table-sm">
                                <tr>
                                    <td class="text-muted">Subtotal</td>
                                    <td class="text-right">৳ {{ number_format($sale->subtotal, 2) }}</td>
                                </tr>
                                @if($sale->discount_amount > 0)
                                <tr>
                                    <td class="text-muted">
                                        Discount
                                        @if($sale->discount_type === 'percent')
                                            ({{ $sale->discount_value }}%)
                                        @else
                                            (Flat)
                                        @endif
                                    </td>
                                    <td class="text-right text-danger">− ৳ {{ number_format($sale->discount_amount, 2) }}</td>
                                </tr>
                                @endif
                                @if($sale->commission_amount > 0)
                                <tr>
                                    <td class="text-muted">
                                        Commission
                                        @if($sale->commission_type === 'percent')
                                            ({{ $sale->commission_value }}%, info only)
                                        @else
                                            (Flat, info only)
                                        @endif
                                    </td>
                                    <td class="text-right text-secondary">৳ {{ number_format($sale->commission_amount, 2) }}</td>
                                </tr>
                                @endif
                                <tr class="border-top">
                                    <td><strong>Grand Total</strong></td>
                                    <td class="text-right"><strong class="text-success" style="font-size:1.1rem">৳ {{ number_format($sale->total, 2) }}</strong></td>
                                </tr>
                                @if($sale->paid)
                                <tr>
                                    <td class="text-muted">Paid</td>
                                    <td class="text-right">৳ {{ number_format($sale->paid, 2) }}</td>
                                </tr>
                                @if($sale->paid >= $sale->total)
                                <tr>
                                    <td class="text-muted">Change</td>
                                    <td class="text-right text-info">৳ {{ number_format($sale->paid - $sale->total, 2) }}</td>
                                </tr>
                                @endif
                                @endif
                            </table>
                        </div>
                    </div>

                    @if($sale->note)
                    <div class="p-3 bg-light rounded mt-2">
                        <strong>Note:</strong> {{ $sale->note }}
                    </div>
                    @endif

                </div>

                <div class="card-footer text-center">
                    <a href="{{ route('admin.sales.invoice', $sale->id) }}" target="_blank"
                       class="btn btn-primary">
                        <i class="fas fa-print mr-1"></i> Open Printable Invoice
                    </a>
                    <a href="{{ route('admin.sales.create') }}" class="btn btn-success ml-2">
                        <i class="fas fa-plus mr-1"></i> New Sale
                    </a>
                </div>

            </div>
        </div>
    </div>

</div>
</section>

@endsection
