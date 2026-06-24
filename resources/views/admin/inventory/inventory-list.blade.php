@extends('admin.layouts.app')

@section('title', 'Inventory Management')


@section('content')

    <style>
        .quantity-card {
            position: relative;
            background: #fff;
            border-radius: 18px;
            padding: 28px;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: .3s ease;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .06);
            border: 1px solid #f1f5f9;
        }

        .quantity-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, .10);
        }

        .quantity-icon {
            width: 72px;
            height: 72px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: #fff;
            flex-shrink: 0;
        }

        .quantity-content h3 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
            color: #111827;
        }

        .quantity-content p {
            margin: 6px 0 0;
            color: #64748b;
            font-size: 15px;
            font-weight: 500;
        }

        /* PRIMARY */

        .quantity-card-primary .quantity-icon {
            background: linear-gradient(135deg,
                    #3b82f6,
                    #2563eb);

        }

        /* SUCCESS */

        .quantity-card-success .quantity-icon {
            background: linear-gradient(135deg,
                    #10b981,
                    #059669);
            box-shadow: 1px 1px 1px 1px #059669;
        }

        /* WARNING */

        .quantity-card-warning .quantity-icon {
            background: linear-gradient(135deg,
                    #f59e0b,
                    #d97706);
            box-shadow: 1px 1px 1px 1px #d97706;
        }
    </style>



    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Dashboard</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Home</a></li>
                        <li class="breadcrumb-item active">Inventory</li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->




    <section class="content">
        <div class="container-fluid">

            {{-- PRODUCT STOCK SUMMARY --}}
            <div class="d-flex align-items-center mb-3 mt-1">
                <div style="width:4px;height:22px;background:#1F8A70;border-radius:3px;margin-right:10px;"></div>
                <h5 class="mb-0 font-weight-bold" style="color:#1a1a2e;font-size:1.05rem;">Product Stock Summary</h5>
            </div>

            <div class="row mb-4">

                {{-- Total --}}
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 h-100" style="border-radius:16px;box-shadow:0 2px 16px rgba(37,99,235,.13);overflow:hidden;">
                        <div style="height:5px;background:linear-gradient(90deg,#1e40af,#2563eb);"></div>
                        <div class="card-body d-flex align-items-center py-4 px-4" style="gap:18px;">
                            <div style="width:62px;height:62px;min-width:62px;background:linear-gradient(135deg,#1e40af,#2563eb);border-radius:16px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(37,99,235,.3);">
                                <i class="fas fa-boxes" style="font-size:24px;color:#fff;"></i>
                            </div>
                            <div>
                                <div style="font-size:2.2rem;font-weight:800;color:#1a1a2e;line-height:1;">{{ $totalProducts }}</div>
                                <div style="font-size:.82rem;color:#6b7280;font-weight:600;margin-top:4px;text-transform:uppercase;letter-spacing:.4px;">Total Products</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- In Stock --}}
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 h-100" style="border-radius:16px;box-shadow:0 2px 16px rgba(31,138,112,.13);overflow:hidden;">
                        <div style="height:5px;background:linear-gradient(90deg,#1F8A70,#059669);"></div>
                        <div class="card-body d-flex align-items-center py-4 px-4" style="gap:18px;">
                            <div style="width:62px;height:62px;min-width:62px;background:linear-gradient(135deg,#1F8A70,#059669);border-radius:16px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(31,138,112,.3);">
                                <i class="fas fa-check-circle" style="font-size:24px;color:#fff;"></i>
                            </div>
                            <div>
                                <div style="font-size:2.2rem;font-weight:800;color:#1a1a2e;line-height:1;">{{ $inStockProducts }}</div>
                                <div style="font-size:.82rem;color:#6b7280;font-weight:600;margin-top:4px;text-transform:uppercase;letter-spacing:.4px;">In Stock</div>
                                <span style="font-size:.78rem;color:#1F8A70;font-weight:500;">
                                    <i class="fas fa-circle" style="font-size:.45rem;vertical-align:middle;"></i> Available
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Low Stock --}}
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 h-100" style="border-radius:16px;box-shadow:0 2px 16px rgba(217,119,6,.13);overflow:hidden;">
                        <div style="height:5px;background:linear-gradient(90deg,#d97706,#f59e0b);"></div>
                        <div class="card-body d-flex align-items-center py-4 px-4" style="gap:18px;">
                            <div style="width:62px;height:62px;min-width:62px;background:linear-gradient(135deg,#d97706,#f59e0b);border-radius:16px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(217,119,6,.3);">
                                <i class="fas fa-exclamation-triangle" style="font-size:24px;color:#fff;"></i>
                            </div>
                            <div>
                                <div style="font-size:2.2rem;font-weight:800;color:#1a1a2e;line-height:1;">{{ $lowStockProducts }}</div>
                                <div style="font-size:.82rem;color:#6b7280;font-weight:600;margin-top:4px;text-transform:uppercase;letter-spacing:.4px;">Low Stock</div>
                                <span style="font-size:.78rem;color:#d97706;font-weight:500;">
                                    <i class="fas fa-exclamation-circle" style="font-size:.65rem;"></i> Needs restock
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Out of Stock --}}
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="card border-0 h-100" style="border-radius:16px;box-shadow:0 2px 16px rgba(220,38,38,.13);overflow:hidden;">
                        <div style="height:5px;background:linear-gradient(90deg,#dc2626,#ef4444);"></div>
                        <div class="card-body d-flex align-items-center py-4 px-4" style="gap:18px;">
                            <div style="width:62px;height:62px;min-width:62px;background:linear-gradient(135deg,#dc2626,#ef4444);border-radius:16px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(220,38,38,.3);">
                                <i class="fas fa-times-circle" style="font-size:24px;color:#fff;"></i>
                            </div>
                            <div>
                                <div style="font-size:2.2rem;font-weight:800;color:#1a1a2e;line-height:1;">{{ $outOfStockProducts }}</div>
                                <div style="font-size:.82rem;color:#6b7280;font-weight:600;margin-top:4px;text-transform:uppercase;letter-spacing:.4px;">Out of Stock</div>
                                <span style="font-size:.78rem;color:#dc2626;font-weight:500;">
                                    <i class="fas fa-times-circle" style="font-size:.65rem;"></i> Action needed
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>


            <div class="card">
                <div class="card-header">
                    <div class="card-title"> Product Quantity Summary</div>
                </div>
                <div class="card-body">
                    <div class="row mt-4">

                        {{-- TOTAL QUANTITY --}}
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="quantity-card quantity-card-primary"
                                style="box-shadow: 1px 1px 1px 1px #2563eb !important ">
                                <div class="quantity-icon">
                                    <i class="fas fa-cubes"></i>
                                </div>
                                <div class="quantity-content">
                                    <h3>
                                        {{ $totalStockQuantity ?? 0 }}
                                    </h3>
                                    <p>
                                        Total Stock Quantity
                                    </p>
                                </div>
                            </div>

                        </div>

                        {{-- IN STOCK --}}
                        <div class="col-lg-4 col-md-6 mb-4">

                            <div class="quantity-card quantity-card-success"
                                style="box-shadow: 1px 1px 1px 1px #059669 !important ">

                                <div class="quantity-icon">
                                    <i class="fas fa-layer-group"></i>
                                </div>

                                <div class="quantity-content">

                                    <h3>
                                        {{ $inStockQuantity ?? 0 }}
                                    </h3>

                                    <p>
                                        Available Stock Quantity
                                    </p>

                                </div>

                            </div>

                        </div>

                        {{-- LOW STOCK --}}
                        <div class="col-lg-4 col-md-6 mb-4">

                            <div class="quantity-card quantity-card-warning"
                                style="box-shadow: 1px 1px 1px 1px #d97706 !important ">

                                <div class="quantity-icon">
                                    <i class="fas fa-exclamation"></i>
                                </div>

                                <div class="quantity-content">

                                    <h3>
                                        {{ $lowStockQuantity ?? 0 }}
                                    </h3>

                                    <p>
                                        Low Stock Quantity
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>
                </div>
            </div>

            {{-- INVENTORY UPDATE --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Inventory Update
                    </h3>
                </div>

                <div class="card-body">
                    <form action="{{ route('admin.inventory.update') }}" method="POST">
                        @csrf

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show mb-4">
                                <i class="fas fa-check-circle mr-2"></i>
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert">
                                    <span>&times;</span>
                                </button>
                            </div>
                        @endif

                        <div class="row">

                            {{-- Product Select --}}
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-semibold">Product</label>
                                <select id="product_select" name="product_id" class="form-control" required>
                                    <option value="">— Select Product —</option>
                                    @foreach($products as $prod)
                                        <option value="{{ $prod->id }}" data-stock="{{ $prod->stock_quantity }}"
                                            data-purchase="{{ $prod->purchase_price }}"
                                            data-regularprice="{{ $prod->regular_price }}"
                                            data-perprice="{{ $prod->sale_price }}" data-minimum="{{ $prod->minimum_order }}"
                                            data-package="{{ $prod->package_price }}"
                                            data-tax="{{ $prod->tax_percentage ?? 0 }}"
                                            data-discount="{{ $prod->discount_value ?? 0 }}"
                                            data-discounttype="{{ $prod->discount_type ?? 'NONE' }}"
                                            data-sellmode="{{ $prod->sell_mode ?? 'piece' }}">
                                            {{ $prod->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Current Stock (readonly, just for reference) --}}
                            <div class="col-md-2 mb-3">
                                <label class="font-weight-semibold">
                                    Current Stock
                                    <small class="text-muted">()</small>
                                </label>
                                <input type="number" id="current_stock" class="form-control bg-light" readonly>
                            </div>

                            {{-- Add Stock --}}
                            <div class="col-md-2 mb-3">
                                <label class="font-weight-semibold">
                                    Add Stock
                                    <small class="text-muted">(Add new stock)</small>
                                </label>
                                <input type="number" id="stock_quantity" name="stock_quantity" class="form-control" min="0"
                                    placeholder="0 ">
                            </div>

                            {{-- Sell Mode --}}
                            <div class="col-md-2 mb-3">
                                <label class="font-weight-semibold">Sell Mode</label>
                                <select id="sell_mode" name="sell_mode" class="form-control" onchange="onSellModeChange()">
                                    <option value="piece">Piece only</option>
                                    <option value="package">Package only</option>
                                    <option value="both">Both</option>
                                </select>
                            </div>

                            {{-- Pkg Size (shown for package/both) --}}
                            <div class="col-md-2 mb-3" id="min_order_wrap" style="display:none">
                                <label class="font-weight-semibold">Pkg Size (pcs)</label>
                                <input type="number" id="minimum_order" name="minimum_order" class="form-control" min="1"
                                    placeholder="1" oninput="calcPackagePrice()">
                            </div>

                            {{-- Purchase Price --}}
                            <div class="col-md-2 mb-3">
                                <label class="font-weight-semibold">Purchase Price (৳)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">৳</span>
                                    </div>
                                    <input type="number" step="0.01" id="purchase_price" name="purchase_price"
                                        class="form-control" placeholder="0.00">
                                </div>
                            </div>

                            {{-- Regular Price --}}
                            <div class="col-md-2 mb-3">
                                <label class="font-weight-semibold">Regular Price (৳)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">৳</span>
                                    </div>
                                    <input type="number" step="0.01" id="regular_price" name="regular_price"
                                        class="form-control" placeholder="0.00">
                                </div>
                            </div>

                            {{-- Per Piece Price --}}
                            <div class="col-md-2 mb-3">
                                <label class="font-weight-semibold">Per Piece Price (৳)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">৳</span>
                                    </div>
                                    <input type="number" step="0.01" id="per_piece_price" name="per_piece_price"
                                        class="form-control" placeholder="0.00" oninput="calcPackagePrice()" required>
                                </div>
                            </div>

                            {{-- Package Price (shown for package/both, auto calculated) --}}
                            <div class="col-md-3 mb-3" id="package_price_wrap" style="display:none">
                                <label class="font-weight-semibold">
                                    Package Price (৳)
                                    <small class="text-muted">(auto)</small>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">৳</span>
                                    </div>
                                    <input type="number" step="0.01" id="package_price_preview"
                                        class="form-control bg-light" readonly placeholder="Per Piece × Pkg Size">
                                </div>
                                <small class="text-muted">Per Piece × Pkg Size</small>
                            </div>

                            {{-- Tax / VAT --}}
                            <div class="col-md-2 mb-3">
                                <label class="font-weight-semibold">Tax / VAT (%)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" id="tax_percentage" name="tax_percentage"
                                        class="form-control" placeholder="0" min="0" max="100" oninput="updateSummary()">
                                    <div class="input-group-append">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Discount Type --}}
                            <div class="col-md-2 mb-3">
                                <label class="font-weight-semibold">Discount Type</label>
                                <select name="discount_type" id="discount_type" class="form-control"
                                    onchange="updateSummary(); updateDiscountLabel()">
                                    <option value="NONE">No Discount</option>
                                    <option value="FLAT">Flat (৳)</option>
                                    <option value="PERCENTAGE">Percentage (%)</option>
                                </select>
                            </div>

                            {{-- Discount Value --}}
                            <div class="col-md-2 mb-3">
                                <label class="font-weight-semibold">
                                    Discount Value
                                    <span id="discount_unit" class="text-muted">(৳)</span>
                                </label>
                                <input type="number" step="0.01" id="discount_value" name="discount_value"
                                    class="form-control" placeholder="0" min="0" oninput="updateSummary()">
                            </div>

                            {{-- Live Summary Card --}}
                            <div class="col-md-3 mb-3">
                                <label class="font-weight-semibold">Live Summary</label>
                                <div style="
                                                                                    background:#f8fafc;
                                                                                    border:1px solid #e2e8f0;
                                                                                    border-radius:8px;
                                                                                    padding:10px 14px;
                                                                                    font-size:13px;
                                                                                    line-height:24px;
                                                                                ">
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Package Price</span>
                                        <strong id="s_package">—</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Tax Amount</span>
                                        <strong id="s_tax" class="text-warning">—</strong>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Discount</span>
                                        <strong id="s_discount" class="text-danger">—</strong>
                                    </div>
                                    <hr class="my-1">
                                    <div class="d-flex justify-content-between">
                                        <span style="color:#1a365d; font-weight:700;">Final Price</span>
                                        <strong id="s_final" style="color:#1a365d;">—</strong>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save mr-2"></i> Save Inventory
                        </button>

                    </form>

                </div>

            </div>

            {{-- INVENTORY LIST --}}
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Inventory List
                    </h3>


                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover text-nowrap" id="dataTable">
                            <thead>
                                <tr>
                                    <th>SL.</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>SKU</th>
                                    <th>Stock</th>
                                    <th>Purchase Price</th>
                                    <th>Per Piece (৳)</th>
                                    <th>Sell Mode</th>
                                    <th>Tax %</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($products as $product)
                                    <tr>
                                        <td>{{ $loop->iteration }}.</td>
                                        <td>
                                            {{ $product->name }}
                                        </td>

                                        <td>
                                            {{ $product->category->name ?? 'N/A' }}
                                        </td>

                                        <td>{{ $product->sku }}</td>

                                        <td>
                                            {{ $product->stock_quantity }}
                                        </td>

                                        <td>৳ {{ number_format($product->purchase_price, 2) }}</td>
                                        <td>৳ {{ number_format($product->sale_price, 2) }}</td>
                                        <td>
                                            @php $sm = $product->sell_mode ?? 'piece'; @endphp
                                            @if($sm === 'both')
                                                <span class="badge bg-primary">Both</span>
                                            @elseif($sm === 'package')
                                                <span class="badge bg-info">Package</span>
                                            @else
                                                <span class="badge bg-secondary">Piece</span>
                                            @endif
                                        </td>
                                        <td>{{ $product->tax_percentage ?? 0 }}%</td>

                                        <td>
                                            @if($product->stock_quantity == 0)

                                                <span class="badge bg-danger">
                                                    Out of Stock
                                                </span>

                                            @elseif($product->stock_quantity >= 1 && $product->stock_quantity <= 99) <span
                                                    class="badge bg-warning text-dark">
                                                    Low Stock
                                                </span>

                                            @else

                                                <span class="badge bg-success">
                                                    In Stock
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="10" class="text-center">
                                            No inventory products found.
                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const sel = document.getElementById('product_select');
            const curStock = document.getElementById('current_stock');
            const perPriceIn = document.getElementById('per_piece_price');
            const taxIn = document.getElementById('tax_percentage');
            const discValIn = document.getElementById('discount_value');
            const discTypeIn = document.getElementById('discount_type');
            const sellModeIn = document.getElementById('sell_mode');

            // ── Product select  ──
            sel.addEventListener('change', function () {
                const o = this.options[this.selectedIndex];
                if (!o.value) return;

                curStock.value = o.dataset.stock || '0';
                document.getElementById('purchase_price').value = o.dataset.purchase || '';
                document.getElementById('regular_price').value = o.dataset.regularprice || '';
                perPriceIn.value = o.dataset.perprice || '';
                taxIn.value = o.dataset.tax || '0';
                discValIn.value = o.dataset.discount || '0';
                discTypeIn.value = o.dataset.discounttype || 'NONE';
                sellModeIn.value = o.dataset.sellmode || 'piece';

                onSellModeChange();
                updateDiscountLabel();
            });

        });

        // ── Sell Mode toggle ──
        function onSellModeChange() {
            const mode = document.getElementById('sell_mode').value;
            const showPkg = (mode === 'package' || mode === 'both');
            document.getElementById('min_order_wrap').style.display = showPkg ? '' : 'none';
            document.getElementById('package_price_wrap').style.display = showPkg ? '' : 'none';
            if (showPkg) {
                const minIn = document.getElementById('minimum_order');
                if (!minIn.value) minIn.value = '1';
            }
            calcPackagePrice();
        }

        // ── Package Price auto calculate ──
        function calcPackagePrice() {
            const mode = document.getElementById('sell_mode').value;
            const perPrice = parseFloat(document.getElementById('per_piece_price').value) || 0;
            const minIn = document.getElementById('minimum_order');
            const minOrder = (minIn && minIn.value) ? (parseInt(minIn.value) || 1) : 1;
            const pkg = perPrice * minOrder;

            const pkgPrev = document.getElementById('package_price_preview');
            if (pkgPrev) pkgPrev.value = pkg > 0 ? pkg.toFixed(2) : '';

            updateSummary();
        }

        // ── Discount label update ──
        function updateDiscountLabel() {
            const type = document.getElementById('discount_type').value;
            document.getElementById('discount_unit').textContent =
                type === 'PERCENTAGE' ? '(%)' : '(৳)';
            updateSummary();
        }

        // ── Live Summary ──
        function updateSummary() {
            const perPrice = parseFloat(document.getElementById('per_piece_price').value) || 0;
            const minIn = document.getElementById('minimum_order');
            const minOrder = (minIn && minIn.value) ? (parseInt(minIn.value) || 1) : 1;
            const taxPct = parseFloat(document.getElementById('tax_percentage').value) || 0;
            const discVal = parseFloat(document.getElementById('discount_value').value) || 0;
            const discType = document.getElementById('discount_type').value;

            const pkg = perPrice * minOrder;
            const taxAmt = (pkg * taxPct) / 100;

            let discAmt = 0;
            if (discType === 'FLAT') discAmt = discVal;
            if (discType === 'PERCENTAGE') discAmt = (pkg * discVal) / 100;

            const final = pkg + taxAmt - discAmt;

            document.getElementById('s_package').textContent = '৳ ' + pkg.toFixed(2);
            document.getElementById('s_tax').textContent = taxPct > 0 ? '+৳ ' + taxAmt.toFixed(2) : '—';
            document.getElementById('s_discount').textContent = discAmt > 0 ? '-৳ ' + discAmt.toFixed(2) : '—';
            document.getElementById('s_final').textContent = '৳ ' + final.toFixed(2);
        }
    </script>
@endpush