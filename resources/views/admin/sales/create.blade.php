@extends('admin.layouts.app')

@section('title', 'Shop Sale — POS')

@push('styles')
<style>
    /* ── Search dropdown ── */
    #search-dropdown {
        position: absolute;
        z-index: 9999;
        width: 100%;
        max-height: 320px;
        overflow-y: auto;
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 0 0 8px 8px;
        box-shadow: 0 6px 18px rgba(0,0,0,.13);
        display: none;
    }
    #search-dropdown .result-item {
        padding: 10px 14px;
        cursor: pointer;
        border-bottom: 1px solid #f1f3f5;
        transition: background .15s;
    }
    #search-dropdown .result-item:hover { background: #e8f5f1; }
    #search-dropdown .result-item:last-child { border-bottom: none; }

    /* ── Cart ── */
    .cart-empty { color: #adb5bd; text-align: center; padding: 40px 0; }
    #final-total-box { font-size: 1.6rem; font-weight: 800; color: #1F8A70; }
    .checkout-card { position: sticky; top: 70px; }
    .qty-input { width: 72px !important; text-align: center; }

    /* ── Category browse ── */
    #category-product-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        min-height: 60px;
    }
    .cat-product-card {
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        cursor: pointer;
        background: #fff;
        transition: all .18s;
        min-width: 160px;
        max-width: 220px;
        flex: 1;
    }
    .cat-product-card:hover {
        border-color: #1F8A70;
        background: #e8f5f1;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(31,138,112,.15);
    }
    .cat-product-card .pname { font-weight: 600; font-size: .88rem; color: #1a1a2e; }
    .cat-product-card .pprice { font-size: .82rem; color: #1F8A70; font-weight: 700; margin-top:3px; }
    .cat-product-card .pstock { font-size: .75rem; color: #6b7280; margin-top:2px; }
    #cat-products-loading { display:none; text-align:center; padding:20px; color:#6b7280; }
    #cat-products-empty   { display:none; text-align:center; padding:20px; color:#adb5bd; }

    /* ── Section tab pills ── */
    .pos-tab { cursor:pointer; padding:7px 18px; border-radius:20px; font-size:.85rem; font-weight:600; transition:all .15s; border:2px solid #1F8A70; color:#1F8A70; background:#fff; }
    .pos-tab.active { background:#1F8A70; color:#fff; }
</style>
@endpush

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1 class="m-0"><i class="fas fa-cash-register mr-2" style="color:#1F8A70"></i>New Sale (POS)</h1></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard.index') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.sales.index') }}">Sales</a></li>
                    <li class="breadcrumb-item active">New Sale</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<div class="row">

    {{-- LEFT: Search + Category Browse + Cart --}}
    <div class="col-lg-8">

        {{-- Mode Tabs --}}
        <div class="d-flex align-items-center mb-3 gap-2" style="gap:10px;">
            <button class="pos-tab active" id="tab-search" onclick="switchTab('search')">
                <i class="fas fa-search mr-1"></i> Search Medicine
            </button>
            <button class="pos-tab" id="tab-browse" onclick="switchTab('browse')">
                <i class="fas fa-th-large mr-1"></i> Browse by Category
            </button>
        </div>

        {{-- Search Panel --}}
        <div id="panel-search">
            <div class="card card-outline" style="border-color:#1F8A70;">
                <div class="card-header" style="background:linear-gradient(135deg,#1F8A70,#059669);border-radius:11px 11px 0 0;">
                    <h3 class="card-title text-white"><i class="fas fa-pills mr-1"></i> Search Medicine</h3>
                </div>
                <div class="card-body pb-2">
                    <div class="position-relative">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="background:#e8f5f1;border-color:#1F8A70;">
                                    <i class="fas fa-search" style="color:#1F8A70;"></i>
                                </span>
                            </div>
                            <input type="text" id="medicine-search" class="form-control form-control-lg"
                                   placeholder="Type medicine name, SKU or barcode…" autocomplete="off"
                                   style="border-color:#1F8A70;border-left:none;">
                        </div>
                        <div id="search-dropdown"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Browse by Category Panel --}}
        <div id="panel-browse" style="display:none;">
            <div class="card card-outline" style="border-color:#1F8A70;">
                <div class="card-header" style="background:linear-gradient(135deg,#1F8A70,#059669);border-radius:11px 11px 0 0;">
                    <h3 class="card-title text-white"><i class="fas fa-th-large mr-1"></i> Browse by Category</h3>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="font-weight-bold mb-1" style="color:#1a1a2e;">Select Category</label>
                            <select id="category-select" class="form-control" style="border-color:#1F8A70;border-radius:8px;">
                                <option value="">— Choose a Category —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="font-weight-bold mb-1" style="color:#1a1a2e;">Select Medicine</label>
                            <select id="medicine-select" class="form-control" style="border-color:#1F8A70;border-radius:8px;" disabled>
                                <option value="">— Select category first —</option>
                            </select>
                        </div>
                    </div>
                    <button type="button" id="add-from-select-btn"
                            class="btn btn-success btn-sm px-4" disabled
                            style="background:#1F8A70;border-color:#1F8A70;border-radius:8px;">
                        <i class="fas fa-cart-plus mr-1"></i> Add to Cart
                    </button>
                    <hr class="my-3">
                    <div id="cat-products-loading"><i class="fas fa-spinner fa-spin mr-1"></i> Loading medicines…</div>
                    <div id="cat-products-empty"><i class="fas fa-box-open fa-2x d-block mb-2"></i>No medicines in this category or all out of stock.</div>
                    <div id="category-product-grid"></div>
                </div>
            </div>
        </div>

        {{-- Cart Table --}}
        <div class="card" style="border-radius:12px;overflow:hidden;">
            <div class="card-header d-flex align-items-center justify-content-between" style="background:#f8fafc;border-bottom:2px solid #e2e8f0;">
                <h3 class="card-title mb-0 font-weight-bold" style="color:#1a1a2e;">
                    <i class="fas fa-shopping-basket mr-1" style="color:#1F8A70;"></i> Cart Items
                </h3>
                <span class="badge badge-pill" id="item-count-badge"
                      style="background:#1F8A70;color:#fff;font-size:.82rem;padding:5px 14px;">0 items</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead style="background:linear-gradient(135deg,#f0f4f8,#e8f5f1);">
                            <tr>
                                <th width="40" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">#</th>
                                <th style="font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">Product</th>
                                <th width="110" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">Unit Price</th>
                                <th width="110" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">Qty</th>
                                <th width="120" style="font-size:.78rem;text-transform:uppercase;letter-spacing:.5px;color:#6b7280;">Line Total</th>
                                <th width="50"></th>
                            </tr>
                        </thead>
                        <tbody id="cart-body">
                            <tr id="cart-empty-row">
                                <td colspan="6" class="cart-empty">
                                    <i class="fas fa-shopping-cart fa-3x mb-3 d-block" style="color:#d1d5db;"></i>
                                    <span style="font-size:.95rem;">Search or browse medicines to add to cart</span>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot id="cart-foot" style="display:none">
                            <tr style="background:#f0f9f6;">
                                <td colspan="4" class="text-right font-weight-bold pr-3" style="color:#374151;">Subtotal:</td>
                                <td colspan="2" class="font-weight-bold" id="subtotal-display" style="color:#1F8A70;">৳ 0.00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>{{-- /col-lg-8 --}}

    {{-- RIGHT: Checkout --}}
    <div class="col-lg-4">
        <form id="sale-form" action="{{ route('admin.sales.store') }}" method="POST">
            @csrf

            <div class="card checkout-card" style="border-radius:14px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,.1);">
                <div class="card-header text-white" style="background:linear-gradient(135deg,#1F8A70,#059669);padding:14px 18px;">
                    <h3 class="card-title mb-0 font-weight-bold"><i class="fas fa-receipt mr-1"></i> Checkout</h3>
                </div>
                <div class="card-body" style="background:#fafffe;">

                    {{-- Summary Row --}}
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <span class="text-muted">Subtotal</span>
                        <strong id="summary-subtotal" style="color:#1a1a2e;">৳ 0.00</strong>
                    </div>

                    {{-- Discount --}}
                    <div class="form-group mb-2">
                        <label class="font-weight-bold mb-1" style="font-size:.85rem;color:#374151;">
                            <i class="fas fa-tag mr-1" style="color:#e11d48;"></i>Discount
                        </label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <select name="discount_type" id="discount_type" class="form-control form-control-sm" style="border-radius:6px 0 0 6px;border-color:#d1d5db;">
                                    <option value="">None</option>
                                    <option value="flat">Flat (৳)</option>
                                    <option value="percent">% Percent</option>
                                </select>
                            </div>
                            <input type="number" name="discount_value" id="discount_value"
                                   class="form-control" min="0" step="0.01" placeholder="0"
                                   value="{{ old('discount_value') }}" style="border-color:#d1d5db;">
                        </div>
                        <small class="text-muted">Deducted: <span id="discount-amount" class="font-weight-bold" style="color:#e11d48;">৳ 0.00</span></small>
                    </div>

                    {{-- Commission --}}
                    <div class="form-group mb-2">
                        <label class="font-weight-bold mb-1" style="font-size:.85rem;color:#374151;">
                            <i class="fas fa-percentage mr-1" style="color:#d97706;"></i>Commission
                        </label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <select name="commission_type" id="commission_type" class="form-control form-control-sm" style="border-radius:6px 0 0 6px;border-color:#d1d5db;">
                                    <option value="">None</option>
                                    <option value="flat">Flat (৳)</option>
                                    <option value="percent">% Percent</option>
                                </select>
                            </div>
                            <input type="number" name="commission_value" id="commission_value"
                                   class="form-control" min="0" step="0.01" placeholder="0"
                                   value="{{ old('commission_value') }}" style="border-color:#d1d5db;">
                        </div>
                        <small class="text-muted">Deducted: <span id="commission-amount" class="font-weight-bold" style="color:#d97706;">৳ 0.00</span></small>
                    </div>

                    <hr style="border-color:#e2e8f0;">

                    {{-- Final Total --}}
                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 rounded" style="background:#e8f5f1;">
                        <span class="font-weight-bold" style="font-size:1rem;color:#1a1a2e;">Final Total</span>
                        <span id="final-total-box">৳ 0.00</span>
                    </div>

                    <hr style="border-color:#e2e8f0;">

                    {{-- Customer Info --}}
                    <div class="form-group mb-2">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="background:#e8f5f1;"><i class="fas fa-user" style="color:#1F8A70;"></i></span>
                            </div>
                            <input type="text" name="customer_name" class="form-control"
                                   placeholder="Customer Name (optional)" value="{{ old('customer_name') }}">
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="background:#e8f5f1;"><i class="fas fa-phone" style="color:#1F8A70;"></i></span>
                            </div>
                            <input type="text" name="customer_mobile" class="form-control"
                                   placeholder="Customer Mobile (optional)" value="{{ old('customer_mobile') }}">
                        </div>
                    </div>

                    {{-- Payment --}}
                    <div class="form-group mb-2">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="background:#e8f5f1;"><i class="fas fa-credit-card" style="color:#1F8A70;"></i></span>
                            </div>
                            <select name="payment_method" class="form-control">
                                <option value="">— Payment Method —</option>
                                <option value="cash"  {{ old('payment_method') === 'cash'  ? 'selected' : '' }}>Cash</option>
                                <option value="bkash" {{ old('payment_method') === 'bkash' ? 'selected' : '' }}>bKash</option>
                                <option value="nagad" {{ old('payment_method') === 'nagad' ? 'selected' : '' }}>Nagad</option>
                                <option value="card"  {{ old('payment_method') === 'card'  ? 'selected' : '' }}>Card</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mb-2">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text" style="background:#e8f5f1;font-weight:700;color:#1F8A70;">৳</span>
                            </div>
                            <input type="number" name="paid" class="form-control"
                                   step="0.01" min="0" placeholder="Amount Paid" value="{{ old('paid') }}">
                        </div>
                    </div>

                    {{-- Note --}}
                    <div class="form-group mb-0">
                        <textarea name="note" class="form-control form-control-sm" rows="2"
                                  placeholder="Note (optional)">{{ old('note') }}</textarea>
                    </div>

                </div>
                <div class="card-footer p-2" style="background:#f0f9f6;border-top:2px solid #e8f5f1;">
                    <button type="submit" id="submit-btn" class="btn btn-block btn-lg font-weight-bold" disabled
                            style="background:linear-gradient(135deg,#1F8A70,#059669);color:#fff;border:none;border-radius:10px;letter-spacing:.5px;">
                        <i class="fas fa-file-invoice mr-2"></i> Generate Invoice
                    </button>
                </div>
            </div>

        </form>
    </div>{{-- /col-lg-4 --}}

</div>{{-- /row --}}
</div>
</section>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    // ── State ────────────────────────────────────────────────────
    let cart = []; // [{product_id, name, sku, unit_price, stock, qty}]

    // ── DOM refs ─────────────────────────────────────────────────
    const searchInput    = document.getElementById('medicine-search');
    const searchDropdown = document.getElementById('search-dropdown');
    const cartBody       = document.getElementById('cart-body');
    const cartFoot       = document.getElementById('cart-foot');
    const saleForm       = document.getElementById('sale-form');

    // ── Tab switch ────────────────────────────────────────────────
    window.switchTab = function (tab) {
        document.getElementById('panel-search').style.display = tab === 'search' ? '' : 'none';
        document.getElementById('panel-browse').style.display = tab === 'browse' ? '' : 'none';
        document.getElementById('tab-search').classList.toggle('active', tab === 'search');
        document.getElementById('tab-browse').classList.toggle('active', tab === 'browse');
    };

    // ── Search / AJAX ─────────────────────────────────────────────
    let searchTimer;
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            const q = this.value.trim();
            if (q.length < 2) { searchDropdown.style.display = 'none'; return; }
            searchTimer = setTimeout(() => fetchProducts(q), 280);
        });
    }

    document.addEventListener('click', function (e) {
        if (searchInput && !searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
            searchDropdown.style.display = 'none';
        }
    });

    function fetchProducts(q) {
        fetch('{{ route('admin.sales.search') }}?q=' + encodeURIComponent(q), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(list => {
            if (!list.length) {
                searchDropdown.innerHTML = '<div class="result-item text-muted">No results found</div>';
            } else {
                searchDropdown.innerHTML = list.map(p => `
                    <div class="result-item" data-id="${p.id}" data-name="${escHtml(p.name)}"
                         data-sku="${escHtml(p.sku||'')}" data-price="${p.sale_price}" data-stock="${p.stock_quantity}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>${escHtml(p.name)}</strong>
                                ${p.sku ? `<span class="text-muted small ml-1">SKU: ${escHtml(p.sku)}</span>` : ''}
                            </div>
                            <div class="text-right ml-2 flex-shrink-0">
                                <span class="font-weight-bold" style="color:#1F8A70;">৳ ${parseFloat(p.sale_price).toFixed(2)}</span>
                                <br><span class="badge badge-${p.stock_quantity < 10 ? 'warning' : 'success'} badge-sm">Stock: ${p.stock_quantity}</span>
                            </div>
                        </div>
                    </div>
                `).join('');
            }
            searchDropdown.style.display = 'block';

            searchDropdown.querySelectorAll('.result-item[data-id]').forEach(el => {
                el.addEventListener('click', function () {
                    addToCart({
                        product_id: this.dataset.id,
                        name:       this.dataset.name,
                        sku:        this.dataset.sku,
                        unit_price: parseFloat(this.dataset.price),
                        stock:      parseInt(this.dataset.stock),
                        qty:        1
                    });
                    searchDropdown.style.display = 'none';
                    searchInput.value = '';
                    searchInput.focus();
                });
            });
        })
        .catch(() => { searchDropdown.style.display = 'none'; });
    }

    // ── Category Browse ──────────────────────────────────────────
    const categorySelect  = document.getElementById('category-select');
    const medicineSelect  = document.getElementById('medicine-select');
    const addFromSelectBtn = document.getElementById('add-from-select-btn');
    const productGrid     = document.getElementById('category-product-grid');
    const loadingEl       = document.getElementById('cat-products-loading');
    const emptyEl         = document.getElementById('cat-products-empty');

    let categoryProducts  = []; // products for current category

    if (categorySelect) {
        categorySelect.addEventListener('change', function () {
            const catId = this.value;
            productGrid.innerHTML = '';
            medicineSelect.innerHTML = '<option value="">— Loading… —</option>';
            medicineSelect.disabled = true;
            addFromSelectBtn.disabled = true;

            if (!catId) {
                medicineSelect.innerHTML = '<option value="">— Select category first —</option>';
                return;
            }

            loadingEl.style.display = 'block';
            emptyEl.style.display   = 'none';

            fetch('{{ route('admin.sales.products-by-category') }}?category_id=' + encodeURIComponent(catId), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(list => {
                loadingEl.style.display = 'none';
                categoryProducts = list;

                if (!list.length) {
                    emptyEl.style.display = 'block';
                    medicineSelect.innerHTML = '<option value="">— No medicines found —</option>';
                    return;
                }

                // Populate dropdown
                medicineSelect.innerHTML = '<option value="">— Select medicine —</option>' +
                    list.map(p => `<option value="${p.id}" data-price="${p.sale_price}" data-stock="${p.stock_quantity}" data-sku="${escHtml(p.sku||'')}">${escHtml(p.name)}</option>`).join('');
                medicineSelect.disabled = false;

                // Populate grid cards
                productGrid.innerHTML = list.map(p => `
                    <div class="cat-product-card" data-id="${p.id}" data-name="${escHtml(p.name)}"
                         data-sku="${escHtml(p.sku||'')}" data-price="${p.sale_price}" data-stock="${p.stock_quantity}">
                        <div class="pname">${escHtml(p.name)}</div>
                        <div class="pprice">৳ ${parseFloat(p.sale_price).toFixed(2)}</div>
                        <div class="pstock"><i class="fas fa-box-open mr-1"></i>Stock: ${p.stock_quantity}</div>
                    </div>
                `).join('');

                // Card click → add to cart
                productGrid.querySelectorAll('.cat-product-card').forEach(card => {
                    card.addEventListener('click', function () {
                        addToCart({
                            product_id: this.dataset.id,
                            name:       this.dataset.name,
                            sku:        this.dataset.sku,
                            unit_price: parseFloat(this.dataset.price),
                            stock:      parseInt(this.dataset.stock),
                            qty:        1
                        });
                        // Visual flash
                        this.style.background = '#d1fae5';
                        setTimeout(() => this.style.background = '', 400);
                    });
                });
            })
            .catch(() => {
                loadingEl.style.display = 'none';
                emptyEl.style.display   = 'block';
            });
        });
    }

    if (medicineSelect) {
        medicineSelect.addEventListener('change', function () {
            addFromSelectBtn.disabled = !this.value;
        });
    }

    if (addFromSelectBtn) {
        addFromSelectBtn.addEventListener('click', function () {
            const opt = medicineSelect.options[medicineSelect.selectedIndex];
            if (!opt || !opt.value) return;
            addToCart({
                product_id: opt.value,
                name:       opt.text,
                sku:        opt.dataset.sku || '',
                unit_price: parseFloat(opt.dataset.price),
                stock:      parseInt(opt.dataset.stock),
                qty:        1
            });
            medicineSelect.value = '';
            addFromSelectBtn.disabled = true;
        });
    }

    // ── Cart operations ───────────────────────────────────────────
    function addToCart(item) {
        const idx = cart.findIndex(c => c.product_id === item.product_id);
        if (idx >= 0) {
            if (cart[idx].qty < cart[idx].stock) {
                cart[idx].qty++;
            } else {
                showAlert(`Only ${cart[idx].stock} unit(s) in stock for "${item.name}".`);
            }
        } else {
            cart.push({ ...item });
        }
        renderCart();
    }

    function removeFromCart(productId) {
        cart = cart.filter(c => c.product_id !== productId);
        renderCart();
    }

    function setQty(productId, val) {
        const item = cart.find(c => c.product_id === productId);
        if (!item) return;
        let qty = parseInt(val) || 1;
        if (qty < 1) qty = 1;
        if (qty > item.stock) {
            qty = item.stock;
            showAlert(`Max stock is ${item.stock} for "${item.name}".`);
        }
        item.qty = qty;
        renderCart();
    }

    // ── Render ────────────────────────────────────────────────────
    function renderCart() {
        if (!cart.length) {
            cartBody.innerHTML = `
                <tr id="cart-empty-row">
                    <td colspan="6" class="cart-empty">
                        <i class="fas fa-shopping-cart fa-3x mb-3 d-block" style="color:#d1d5db;"></i>
                        <span style="font-size:.95rem;">Search or browse medicines to add to cart</span>
                    </td>
                </tr>`;
            cartFoot.style.display = 'none';
            document.getElementById('submit-btn').disabled = true;
            document.getElementById('item-count-badge').textContent = '0 items';
            updateTotals();
            return;
        }

        cartBody.innerHTML = cart.map((item, i) => `
            <tr>
                <td><span style="color:#6b7280;font-size:.85rem;">${i + 1}</span></td>
                <td>
                    <strong style="color:#1a1a2e;">${escHtml(item.name)}</strong>
                    ${item.sku ? `<br><small class="text-muted">SKU: ${escHtml(item.sku)}</small>` : ''}
                    <br><small style="color:#1F8A70;">Stock: ${item.stock}</small>
                </td>
                <td style="color:#374151;">৳ ${item.unit_price.toFixed(2)}</td>
                <td>
                    <input type="number" class="form-control form-control-sm qty-input text-center"
                           value="${item.qty}" min="1" max="${item.stock}"
                           data-pid="${item.product_id}"
                           style="border-color:#1F8A70;">
                </td>
                <td class="font-weight-bold" style="color:#1F8A70;">৳ ${(item.unit_price * item.qty).toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-btn"
                            data-pid="${item.product_id}" title="Remove"
                            style="border-radius:8px;">
                        <i class="fas fa-times"></i>
                    </button>
                </td>
            </tr>
        `).join('');

        cartFoot.style.display = '';
        document.getElementById('submit-btn').disabled = false;
        document.getElementById('item-count-badge').textContent = cart.length + ' item' + (cart.length !== 1 ? 's' : '');

        cartBody.querySelectorAll('.qty-input').forEach(inp => {
            inp.addEventListener('change', function () { setQty(this.dataset.pid, this.value); });
            inp.addEventListener('blur',   function () { setQty(this.dataset.pid, this.value); });
        });

        cartBody.querySelectorAll('.remove-btn').forEach(btn => {
            btn.addEventListener('click', function () { removeFromCart(this.dataset.pid); });
        });

        updateTotals();
    }

    // ── Live totals ───────────────────────────────────────────────
    function updateTotals() {
        const subtotal = cart.reduce((s, item) => s + (item.unit_price * item.qty), 0);

        const discType = document.getElementById('discount_type').value;
        const discVal  = parseFloat(document.getElementById('discount_value').value) || 0;
        let discAmt = 0;
        if (discType === 'flat')    discAmt = Math.min(discVal, subtotal);
        if (discType === 'percent') discAmt = Math.min(subtotal * discVal / 100, subtotal);

        const commType = document.getElementById('commission_type').value;
        const commVal  = parseFloat(document.getElementById('commission_value').value) || 0;
        let commAmt = 0;
        if (commType === 'flat')    commAmt = commVal;
        if (commType === 'percent') commAmt = subtotal * commVal / 100;

        const finalTotal = subtotal - discAmt - commAmt;

        setText('subtotal-display',  '৳ ' + subtotal.toFixed(2));
        setText('summary-subtotal',  '৳ ' + subtotal.toFixed(2));
        setText('discount-amount',   '৳ ' + discAmt.toFixed(2));
        setText('commission-amount', '৳ ' + commAmt.toFixed(2));
        setText('final-total-box',   '৳ ' + finalTotal.toFixed(2));
    }

    ['discount_type','discount_value','commission_type','commission_value'].forEach(id => {
        const el = document.getElementById(id);
        if (el) { el.addEventListener('input', updateTotals); el.addEventListener('change', updateTotals); }
    });

    // ── Form submit: inject hidden item inputs ─────────────────────
    saleForm.addEventListener('submit', function (e) {
        if (!cart.length) {
            e.preventDefault();
            showAlert('Please add at least one item to the cart.');
            return;
        }
        this.querySelectorAll('input[name^="items["]').forEach(el => el.remove());
        cart.forEach((item, i) => {
            appendHidden(this, `items[${i}][product_id]`, item.product_id);
            appendHidden(this, `items[${i}][quantity]`,   item.qty);
        });
    });

    // ── Helpers ───────────────────────────────────────────────────
    function setText(id, val) {
        const el = document.getElementById(id);
        if (el) el.textContent = val;
    }

    function appendHidden(form, name, value) {
        const inp = document.createElement('input');
        inp.type  = 'hidden';
        inp.name  = name;
        inp.value = value;
        form.appendChild(inp);
    }

    function escHtml(str) {
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }

    function showAlert(msg) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({ icon: 'warning', title: 'Warning', text: msg, confirmButtonColor: '#1F8A70' });
        } else {
            alert(msg);
        }
    }

})();
</script>
@endpush
