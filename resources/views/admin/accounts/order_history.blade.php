@extends('admin.layouts.app')

@section('title', 'Sales History & Profit')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1 class="m-0">Sales History & Profit</h1></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Home</a></li>
                    <li class="breadcrumb-item active">Order History</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

    {{-- ── FILTER ── --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.accounts.order.history') }}">
                <div class="row align-items-end">

                    <div class="col-lg-2 col-md-4 mb-2">
                        <label class="font-weight-semibold">Filter By</label>
                        <select name="filter_type" class="form-control form-control-sm" onchange="toggleFilterInputs(this.value)">
                            <option value="all"   {{ $filterType == 'all'   ? 'selected' : '' }}>All Time</option>
                            <option value="day"   {{ $filterType == 'day'   ? 'selected' : '' }}>By Day</option>
                            <option value="month" {{ $filterType == 'month' ? 'selected' : '' }}>By Month</option>
                            <option value="year"  {{ $filterType == 'year'  ? 'selected' : '' }}>By Year</option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2" id="input-day" style="{{ $filterType == 'day' ? '' : 'display:none;' }}">
                        <label class="font-weight-semibold">Date</label>
                        <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}">
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2" id="input-month" style="{{ $filterType == 'month' ? '' : 'display:none;' }}">
                        <label class="font-weight-semibold">Month</label>
                        <select name="month" class="form-control form-control-sm">
                            @foreach(range(1, 12) as $m)
                                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0,0,0,$m,1)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-4 mb-2" id="input-year" style="{{ in_array($filterType, ['month','year']) ? '' : 'display:none;' }}">
                        <label class="font-weight-semibold">Year</label>
                        <select name="year" class="form-control form-control-sm">
                            @foreach($years as $y)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-4 mb-2">
                        <label class="font-weight-semibold">By Product</label>
                        <select name="product_id" class="form-control form-control-sm">
                            <option value="">All Products</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ $productId == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-auto mb-2">
                        <label class="d-block">&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-sm mr-1">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                        <a href="{{ route('admin.accounts.order.history') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- ── SUMMARY CARDS ── --}}
    <div class="row mb-4">

        <div class="col-lg-3 col-md-6 mb-3">
            <div style="background:linear-gradient(135deg,#1e40af,#2563eb);border-radius:12px;padding:22px 20px;color:#fff;box-shadow:0 4px 15px rgba(37,99,235,.35);">
                <div class="d-flex align-items-center gap-3">
                    <i class="fas fa-cash-register fa-2x" style="opacity:.8"></i>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;">৳ {{ number_format($totalRevenue, 2) }}</div>
                        <div style="font-size:.82rem;opacity:.9;">Total Revenue</div>
                        <small style="opacity:.75;">{{ $totalSales }} sales transactions</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div style="background:linear-gradient(135deg,#7f1d1d,#dc2626);border-radius:12px;padding:22px 20px;color:#fff;box-shadow:0 4px 15px rgba(220,38,38,.35);">
                <div class="d-flex align-items-center gap-3">
                    <i class="fas fa-boxes fa-2x" style="opacity:.8"></i>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;">৳ {{ number_format($totalPurchaseCost, 2) }}</div>
                        <div style="font-size:.82rem;opacity:.9;">Purchase Cost</div>
                        <small style="opacity:.75;">৳ {{ number_format($totalDeductions, 2) }} discount + commission</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div style="background:linear-gradient(135deg,#064e3b,#059669);border-radius:12px;padding:22px 20px;color:#fff;box-shadow:0 4px 15px rgba(5,150,105,.35);">
                <div class="d-flex align-items-center gap-3">
                    <i class="fas fa-chart-line fa-2x" style="opacity:.8"></i>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;">৳ {{ number_format($profit, 2) }}</div>
                        <div style="font-size:.82rem;opacity:.9;">Net Profit</div>
                        <small style="opacity:.75;">Revenue − Purchase Cost</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div style="background:linear-gradient(135deg,#78350f,#d97706);border-radius:12px;padding:22px 20px;color:#fff;box-shadow:0 4px 15px rgba(217,119,6,.35);">
                <div class="d-flex align-items-center gap-3">
                    <i class="fas fa-percentage fa-2x" style="opacity:.8"></i>
                    <div>
                        <div style="font-size:1.5rem;font-weight:800;">
                            @if($totalRevenue > 0)
                                {{ number_format(($profit / $totalRevenue) * 100, 1) }}%
                            @else
                                0%
                            @endif
                        </div>
                        <div style="font-size:.82rem;opacity:.9;">Profit Margin</div>
                        <small style="opacity:.75;">৳ {{ number_format($totalDeductions, 2) }} deducted</small>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── SALES TABLE ── --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom">
            <h3 class="card-title font-weight-bold mb-0">
                <i class="fas fa-list mr-2"></i>Sales Transactions
            </h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>#</th>
                            <th>Invoice</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Served By</th>
                            <th class="text-center">Items</th>
                            <th class="text-right">Subtotal</th>
                            <th class="text-right">Deductions</th>
                            <th class="text-right">Revenue</th>
                            <th class="text-right">Profit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sales as $sale)
                            @php
                                $rowCost = $sale->items->sum(fn($item) =>
                                    ($item->product->purchase_price ?? 0)
                                    / max($item->product->minimum_order ?? 1, 1)
                                    * $item->quantity
                                );
                                $rowProfit = $sale->total - $rowCost;
                                $rowDeductions = $sale->discount_amount + $sale->commission_amount;
                            @endphp
                            <tr>
                                <td>{{ $sales->firstItem() + $loop->index }}</td>
                                <td>
                                    <a href="{{ route('admin.sales.show', $sale->id) }}" class="font-weight-bold text-primary">
                                        {{ $sale->invoice_no }}
                                    </a>
                                </td>
                                <td>
                                    {{ $sale->created_at->format('d M Y') }}<br>
                                    <small class="text-muted">{{ $sale->created_at->format('h:i A') }}</small>
                                </td>
                                <td>{{ $sale->customer_name ?: '—' }}</td>
                                <td>
                                    @if($sale->creator)
                                        {{ $sale->creator->first_name }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-info">{{ $sale->items->count() }}</span>
                                </td>
                                <td class="text-right">৳ {{ number_format($sale->subtotal, 2) }}</td>
                                <td class="text-right text-danger">
                                    @if($rowDeductions > 0)
                                        − ৳ {{ number_format($rowDeductions, 2) }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-right font-weight-bold">৳ {{ number_format($sale->total, 2) }}</td>
                                <td class="text-right font-weight-bold {{ $rowProfit >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $rowProfit >= 0 ? '+' : '' }}৳ {{ number_format($rowProfit, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                    No sales found for the selected period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($sales->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        Showing {{ $sales->firstItem() }}–{{ $sales->lastItem() }} of {{ $sales->total() }}
                    </small>
                    {{ $sales->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>

</div>
</section>

@endsection

@push('scripts')
<script>
function toggleFilterInputs(val) {
    ['input-day','input-month','input-year'].forEach(id => {
        document.getElementById(id).style.display = 'none';
    });
    if (val === 'day')   document.getElementById('input-day').style.display   = '';
    if (val === 'month') { document.getElementById('input-month').style.display = ''; document.getElementById('input-year').style.display = ''; }
    if (val === 'year')  document.getElementById('input-year').style.display  = '';
}
</script>
@endpush
