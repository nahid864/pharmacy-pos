@extends('admin.layouts.app')

@section('title', 'Shop Sale — POS')

@push('styles')
<style>
    #search-dropdown {
        position: absolute;
        z-index: 9999;
        width: 100%;
        max-height: 320px;
        overflow-y: auto;
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 0 0 6px 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,.12);
        display: none;
    }
    #search-dropdown .result-item {
        padding: 10px 14px;
        cursor: pointer;
        border-bottom: 1px solid #f1f3f5;
        transition: background .15s;
    }
    #search-dropdown .result-item:hover { background: #f0f6ff; }
    #search-dropdown .result-item:last-child { border-bottom: none; }
    .cart-empty { color: #adb5bd; text-align: center; padding: 40px 0; }
    #final-total-box { font-size: 1.6rem; font-weight: 800; color: #1a7a3e; }
    .checkout-card { position: sticky; top: 70px; }
    .qty-input { width: 72px !important; text-align: center; }
</style>
@endpush

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1 class="m-0">Shop Sale</h1></div>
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

    {{-- LEFT: Search + Cart --}}
    <div class="col-lg-8">

        {{-- Search --}}
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-search mr-1"></i> Search Medicine</h3>
            </div>
            <div class="card-body pb-2">
                <div class="position-relative">
                    <input type="text" id="medicine-search" class="form-control form-control-lg"
                           placeholder="Type medicine name, SKU, or barcode…" autocomplete="off">
                    <div id="search-dropdown"></div>
                </div>
            </div>
        </div>

        {{-- Cart Table --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-shopping-basket mr-1"></i> Cart Items</h3>
                <div class="card-tools">
                    <span class="badge badge-primary" id="item-count-badge">0 items</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th width="40">#</th>
                                <th>Product</th>
                                <th width="110">Unit Price</th>
                                <th width="110">Qty</th>
                                <th width="120">Line Total</th>
                                <th width="50"></th>
                            </tr>
                        </thead>
                        <tbody id="cart-body">
                            <tr id="cart-empty-row">
                                <td colspan="6" class="cart-empty">
                                    <i class="fas fa-shopping-cart fa-3x mb-3 d-block"></i>
                                    Search and add medicines above
                                </td>
                            </tr>
                        </tbody>
                        <tfoot id="cart-foot" style="display:none">
                            <tr class="bg-light">
                                <td colspan="4" class="text-right font-weight-bold pr-3">Subtotal:</td>
                                <td colspan="2" class="font-weight-bold text-success" id="subtotal-display">৳ 0.00</td>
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

            <div class="card checkout-card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title"><i class="fas fa-receipt mr-1"></i> Checkout</h3>
                </div>
                <div class="card-body">

                    {{-- Summary Row --}}
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                        <span class="text-muted">Subtotal</span>
                        <strong id="summary-subtotal">৳ 0.00</strong>
                    </div>

                    {{-- Discount --}}
                    <div class="form-group mb-2">
                        <label class="font-weight-semibold mb-1">Discount</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <select name="discount_type" id="discount_type" class="form-control form-control-sm" style="border-radius:4px 0 0 4px">
                                    <option value="">None</option>
                                    <option value="flat">Flat (৳)</option>
                                    <option value="percent">% Percent</option>
                                </select>
                            </div>
                            <input type="number" name="discount_value" id="discount_value"
                                   class="form-control" min="0" step="0.01" placeholder="0" value="{{ old('discount_value') }}">
                        </div>
                        <small class="text-muted">Discount deducted: <span id="discount-amount" class="text-danger font-weight-bold">৳ 0.00</span></small>
                    </div>

                    {{-- Commission --}}
                    <div class="form-group mb-2">
                        <label class="font-weight-semibold mb-1">Commission</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <select name="commission_type" id="commission_type" class="form-control form-control-sm" style="border-radius:4px 0 0 4px">
                                    <option value="">None</option>
                                    <option value="flat">Flat (৳)</option>
                                    <option value="percent">% Percent</option>
                                </select>
                            </div>
                            <input type="number" name="commission_value" id="commission_value"
                                   class="form-control" min="0" step="0.01" placeholder="0" value="{{ old('commission_value') }}">
                        </div>
                        <small class="text-muted">Commission deducted: <span id="commission-amount" class="text-danger font-weight-bold">৳ 0.00</span></small>
                    </div>

                    <hr>

                    {{-- Final Total --}}
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="font-weight-bold" style="font-size:1rem">Final Total</span>
                        <span id="final-total-box">৳ 0.00</span>
                    </div>

                    <hr>

                    {{-- Customer Info --}}
                    <div class="form-group mb-2">
                        <input type="text" name="customer_name" class="form-control form-control-sm"
                               placeholder="Customer Name (optional)" value="{{ old('customer_name') }}">
                    </div>
                    <div class="form-group mb-2">
                        <input type="text" name="customer_mobile" class="form-control form-control-sm"
                               placeholder="Customer Mobile (optional)" value="{{ old('customer_mobile') }}">
                    </div>

                    {{-- Payment --}}
                    <div class="form-group mb-2">
                        <select name="payment_method" class="form-control form-control-sm">
                            <option value="">— Payment Method —</option>
                            <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="bkash" {{ old('payment_method') === 'bkash' ? 'selected' : '' }}>bKash</option>
                            <option value="nagad" {{ old('payment_method') === 'nagad' ? 'selected' : '' }}>Nagad</option>
                            <option value="card" {{ old('payment_method') === 'card' ? 'selected' : '' }}>Card</option>
                        </select>
                    </div>
                    <div class="form-group mb-2">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text">৳</span></div>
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
                <div class="card-footer p-2">
                    <button type="submit" id="submit-btn" class="btn btn-success btn-block btn-lg" disabled>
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

    // ── State ───────────────────────────────────────────────────
    let cart = []; // [{product_id, name, sku, unit_price, stock, qty}]

    // ── DOM refs ────────────────────────────────────────────────
    const searchInput    = document.getElementById('medicine-search');
    const searchDropdown = document.getElementById('search-dropdown');
    const cartBody       = document.getElementById('cart-body');
    const cartFoot       = document.getElementById('cart-foot');
    const saleForm       = document.getElementById('sale-form');

    // ── Search / AJAX ───────────────────────────────────────────
    let searchTimer;
    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        const q = this.value.trim();
        if (q.length < 2) { searchDropdown.style.display = 'none'; return; }
        searchTimer = setTimeout(() => fetchProducts(q), 280);
    });

    document.addEventListener('click', function (e) {
        if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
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
                                <span class="text-primary font-weight-bold">৳ ${parseFloat(p.sale_price).toFixed(2)}</span>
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

    // ── Cart operations ─────────────────────────────────────────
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

    // ── Render ──────────────────────────────────────────────────
    function renderCart() {
        if (!cart.length) {
            cartBody.innerHTML = `
                <tr id="cart-empty-row">
                    <td colspan="6" class="cart-empty">
                        <i class="fas fa-shopping-cart fa-3x mb-3 d-block"></i>
                        Search and add medicines above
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
                <td>${i + 1}</td>
                <td>
                    <strong>${escHtml(item.name)}</strong>
                    ${item.sku ? `<br><small class="text-muted">SKU: ${escHtml(item.sku)}</small>` : ''}
                    <br><small class="text-info">Stock: ${item.stock}</small>
                </td>
                <td>৳ ${item.unit_price.toFixed(2)}</td>
                <td>
                    <input type="number" class="form-control form-control-sm qty-input text-center"
                           value="${item.qty}" min="1" max="${item.stock}"
                           data-pid="${item.product_id}">
                </td>
                <td class="font-weight-bold">৳ ${(item.unit_price * item.qty).toFixed(2)}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-btn"
                            data-pid="${item.product_id}" title="Remove">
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

    // ── Live totals ─────────────────────────────────────────────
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

    // ── Form submit: inject hidden item inputs ───────────────────
    saleForm.addEventListener('submit', function (e) {
        if (!cart.length) {
            e.preventDefault();
            showAlert('Please add at least one item to the cart.');
            return;
        }

        // Remove any leftover item inputs
        this.querySelectorAll('input[name^="items["]').forEach(el => el.remove());

        // Inject item arrays
        cart.forEach((item, i) => {
            appendHidden(this, `items[${i}][product_id]`, item.product_id);
            appendHidden(this, `items[${i}][quantity]`,   item.qty);
        });
    });

    // ── Helpers ─────────────────────────────────────────────────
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
            Swal.fire({ icon: 'warning', title: 'Warning', text: msg, confirmButtonColor: '#3085d6' });
        } else {
            alert(msg);
        }
    }

})();
</script>
@endpush
