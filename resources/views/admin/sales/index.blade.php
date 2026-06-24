@extends('admin.layouts.app')

@section('title', 'Shop Sales')

@push('styles')
<style>
    .sales-table thead th {
        font-size: .75rem;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #6b7280;
        background: linear-gradient(135deg,#f0f4f8,#e8f5f1);
        white-space: nowrap;
    }
    .sales-table tbody tr:hover { background: #f0f9f6 !important; }
    .invoice-link { font-weight: 700; color: #1F8A70 !important; }
    .invoice-link:hover { color: #166a57 !important; text-decoration: underline; }
    .amount-cell { font-weight: 700; }
    .amount-total  { color: #1F8A70; }
    .amount-paid   { color: #2563eb; }
    .amount-disc   { color: #e11d48; }
    .amount-comm   { color: #d97706; }
    .amount-zero   { color: #9ca3af; font-weight: 400; }
</style>
@endpush

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-history mr-2" style="color:#1F8A70;"></i>Sales History</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Home</a></li>
                    <li class="breadcrumb-item active">Shop Sales</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- Filter --}}
    <div class="card card-outline" style="border-color:#1F8A70;border-radius:12px;overflow:hidden;">
        <div class="card-header" style="background:linear-gradient(135deg,#f0f9f6,#e8f5f1);">
            <h3 class="card-title font-weight-bold" style="color:#1F8A70;">
                <i class="fas fa-filter mr-1"></i> Filter
            </h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.sales.index') }}">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="background:#e8f5f1;">
                                    <i class="fas fa-file-invoice" style="color:#1F8A70;"></i>
                                </span>
                            </div>
                            <input type="text" name="invoice_no" class="form-control"
                                   placeholder="Invoice No" value="{{ request('invoice_no') }}">
                        </div>
                    </div>
                    <div class="col-md-3 mb-2">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="background:#e8f5f1;">
                                    <i class="fas fa-user" style="color:#1F8A70;"></i>
                                </span>
                            </div>
                            <input type="text" name="customer" class="form-control"
                                   placeholder="Customer name / mobile" value="{{ request('customer') }}">
                        </div>
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="date" name="date_from" class="form-control form-control-sm"
                               value="{{ request('date_from') }}" style="border-color:#d1d5db;">
                    </div>
                    <div class="col-md-2 mb-2">
                        <input type="date" name="date_to" class="form-control form-control-sm"
                               value="{{ request('date_to') }}" style="border-color:#d1d5db;">
                    </div>
                    <div class="col-md-2 mb-2">
                        <button class="btn btn-sm btn-block font-weight-bold" type="submit"
                                style="background:#1F8A70;color:#fff;border-radius:8px;">
                            <i class="fas fa-search mr-1"></i> Search
                        </button>
                    </div>
                </div>
                @if(request()->hasAny(['invoice_no','customer','date_from','date_to']))
                    <a href="{{ route('admin.sales.index') }}" class="btn btn-sm btn-outline-secondary mt-1">
                        <i class="fas fa-times mr-1"></i> Clear Filters
                    </a>
                @endif
            </form>
        </div>
    </div>

    {{-- Sales List --}}
    <div class="card" style="border-radius:12px;overflow:hidden;">
        <div class="card-header d-flex align-items-center" style="background:#f8fafc;border-bottom:2px solid #e8f5f1;">
            <h3 class="card-title font-weight-bold mb-0" style="color:#1a1a2e;">
                <i class="fas fa-list mr-1" style="color:#1F8A70;"></i> All Sales
            </h3>
            <div class="ml-auto">
                <a href="{{ route('admin.sales.create') }}" class="btn btn-sm font-weight-bold px-4"
                   style="background:#1F8A70;color:#fff;border-radius:8px;">
                    <i class="fas fa-plus mr-1"></i> New Sale
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 sales-table">
                    <thead>
                        <tr>
                            <th width="45">#</th>
                            <th>Invoice No</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Generated By</th>
                            <th width="65" class="text-center">Items</th>
                            <th width="110" class="text-right">Total</th>
                            <th width="100" class="text-right">Discount</th>
                            <th width="110" class="text-right">Commission</th>
                            <th width="110" class="text-right">Total Paid</th>
                            <th width="90" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            <tr>
                                <td style="color:#6b7280;font-size:.85rem;">{{ $sales->firstItem() + $loop->index }}</td>
                                <td>
                                    <a href="{{ route('admin.sales.show', $sale->id) }}" class="invoice-link">
                                        {{ $sale->invoice_no }}
                                    </a>
                                </td>
                                <td>
                                    <span style="color:#374151;font-size:.88rem;">{{ $sale->created_at->format('d M Y') }}</span><br>
                                    <small class="text-muted">{{ $sale->created_at->format('h:i A') }}</small>
                                </td>
                                <td>
                                    @if($sale->customer_name)
                                        <span style="color:#1a1a2e;font-weight:500;">{{ $sale->customer_name }}</span>
                                        @if($sale->customer_mobile)
                                            <br><small class="text-muted">{{ $sale->customer_mobile }}</small>
                                        @endif
                                    @else
                                        <span class="text-muted">Walk-in</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sale->creator)
                                        <span class="badge badge-pill" style="background:#e8f5f1;color:#1F8A70;font-weight:600;font-size:.8rem;padding:5px 10px;">
                                            <i class="fas fa-user-circle mr-1"></i>
                                            {{ trim(($sale->creator->first_name ?? '') . ' ' . ($sale->creator->last_name ?? '')) ?: 'Unknown' }}
                                        </span>
                                    @else
                                        <span class="badge badge-pill" style="background:#f1f5f9;color:#9ca3af;font-size:.8rem;padding:5px 10px;">
                                            <i class="fas fa-robot mr-1"></i> System
                                        </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-info" style="font-size:.8rem;padding:4px 10px;">
                                        {{ $sale->items_count ?? '—' }}
                                    </span>
                                </td>
                                <td class="text-right">
                                    <span class="amount-cell amount-total">৳ {{ number_format($sale->total, 2) }}</span>
                                </td>
                                <td class="text-right">
                                    @if(($sale->discount_amount ?? 0) > 0)
                                        <span class="amount-cell amount-disc">
                                            -৳ {{ number_format($sale->discount_amount, 2) }}
                                        </span>
                                    @else
                                        <span class="amount-zero">—</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    @if(($sale->commission_amount ?? 0) > 0)
                                        <span class="amount-cell amount-comm">
                                            -৳ {{ number_format($sale->commission_amount, 2) }}
                                        </span>
                                    @else
                                        <span class="amount-zero">—</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    @if(($sale->paid ?? 0) > 0)
                                        <span class="amount-cell amount-paid">৳ {{ number_format($sale->paid, 2) }}</span>
                                    @else
                                        <span class="amount-zero">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.sales.show', $sale->id) }}"
                                       class="btn btn-sm btn-outline-primary" title="View"
                                       style="border-radius:7px;">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.sales.pos-invoice', $sale->id) }}"
                                       class="btn btn-sm ml-1" title="POS Invoice" target="_blank"
                                       style="border-radius:7px;background:#e8f5f1;color:#1F8A70;border:1px solid #1F8A70;">
                                        <i class="fas fa-receipt"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-5 text-muted">
                                    <i class="fas fa-inbox fa-3x d-block mb-3" style="color:#d1d5db;"></i>
                                    No sales found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($sales->hasPages())
            <div class="card-footer" style="background:#f8fafc;">
                {{ $sales->links() }}
            </div>
        @endif
    </div>

</div>
</section>

@endsection
