@php
    $isEdit  = $isEdit ?? false;
    $product = $product ?? null;
@endphp

<form method="POST" action="{{ $isEdit
    ? route('admin.products.update', $product->id)
    : route('admin.products.store') }}">

    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="row g-4">

        {{-- ════════════════════════════════ LEFT ════════════════════════════════ --}}
        <div class="col-lg-8">

            {{-- Basic Information --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Basic Information</h5>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Medicine / Product Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control rounded-3 @error('name') is-invalid @enderror"
                            placeholder="e.g. Napa 500mg Tablet"
                            value="{{ old('name', $isEdit && $product ? $product->name : '') }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">SKU <span class="text-danger">*</span></label>
                            <input type="text" name="sku" class="form-control rounded-3 @error('sku') is-invalid @enderror"
                                placeholder="e.g. NAPA-500-TAB"
                                value="{{ old('sku', $isEdit && $product ? $product->sku : '') }}">
                            @error('sku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Barcode <small class="text-muted">(optional)</small></label>
                            <input type="text" name="barcode" class="form-control rounded-3"
                                placeholder="Scan or enter barcode"
                                value="{{ old('barcode', $isEdit && $product ? $product->barcode : '') }}">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pricing & Inventory --}}
            <div class="card border-0 shadow-sm rounded-4 mt-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Pricing & Inventory</h5>

                    <div class="row">

                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-semibold">Purchase Price</label>
                            <input type="number" step="0.01" name="purchase_price" class="form-control rounded-3"
                                placeholder="0.00"
                                value="{{ old('purchase_price', $isEdit ? $product->purchase_price : '') }}">
                            @error('purchase_price')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-semibold">Regular / MRP Price</label>
                            <input type="number" step="0.01" name="regular_price" class="form-control rounded-3"
                                placeholder="0.00"
                                value="{{ old('regular_price', $isEdit ? $product->regular_price : '') }}">
                            @error('regular_price')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-semibold">Per Piece Sale Price</label>
                            <input type="number" step="0.01" name="sale_price" class="form-control rounded-3"
                                placeholder="0.00"
                                value="{{ old('sale_price', $isEdit ? $product->sale_price : '') }}">
                            @error('sale_price')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-semibold">Stock Quantity <small class="text-muted">(pieces)</small></label>
                            <input type="number" name="stock_quantity" class="form-control rounded-3"
                                placeholder="0"
                                value="{{ old('stock_quantity', $isEdit ? $product->stock_quantity : '') }}">
                            @error('stock_quantity')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-semibold">Sell Mode</label>
                            @php $currentSellMode = $isEdit ? ($product->sell_mode ?? 'piece') : 'piece'; @endphp
                            <select name="sell_mode" id="sell_mode_select" class="form-select rounded-3">
                                <option value="piece"   {{ $currentSellMode === 'piece'   ? 'selected' : '' }}>Piece only</option>
                                <option value="package" {{ $currentSellMode === 'package' ? 'selected' : '' }}>Package only</option>
                                <option value="both"    {{ $currentSellMode === 'both'    ? 'selected' : '' }}>Both (piece &amp; package)</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-semibold">Pieces per Package</label>
                            <input type="number" name="minimum_order" class="form-control rounded-3"
                                placeholder="1"
                                value="{{ old('minimum_order', $isEdit ? $product->minimum_order : 1) }}">
                            @error('minimum_order')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-4" id="package_price_wrap"
                            style="{{ in_array($currentSellMode, ['package','both']) ? '' : 'display:none;' }}">
                            <label class="form-label fw-semibold">Package Price <small class="text-muted">(per package)</small></label>
                            <input type="number" step="0.01" name="package_price" class="form-control rounded-3"
                                placeholder="0.00"
                                value="{{ old('package_price', $isEdit ? $product->package_price : '') }}">
                            @error('package_price')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-4">
                            <label class="form-label fw-semibold">Tax % <small class="text-muted">(optional)</small></label>
                            <input type="number" step="0.01" name="tax_percentage" class="form-control rounded-3"
                                placeholder="0"
                                value="{{ old('tax_percentage', $isEdit ? $product->tax_percentage : 0) }}">
                        </div>

                    </div>

                    <script>
                        (function () {
                            var sel  = document.getElementById('sell_mode_select');
                            var wrap = document.getElementById('package_price_wrap');
                            if (!sel || !wrap) return;
                            function toggle() {
                                wrap.style.display = (sel.value === 'package' || sel.value === 'both') ? '' : 'none';
                            }
                            sel.addEventListener('change', toggle);
                        })();
                    </script>

                </div>
            </div>

        </div>

        {{-- ════════════════════════════════ RIGHT ════════════════════════════════ --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Product Settings</h5>

                    {{-- CATEGORY --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category_id" id="category_select" class="form-select rounded-3">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ ($isEdit && $product && $product->category_id == $category->id) ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @foreach($category->children as $child)
                                    <option value="{{ $child->id }}"
                                        {{ ($isEdit && $product && $product->category_id == $child->id) ? 'selected' : '' }}>
                                        └── {{ $child->name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                        @error('category_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- QUICK ADD CATEGORY --}}
                    <div class="mb-4">
                        <a href="#" id="toggle_cat_form" class="text-success small fw-semibold text-decoration-none">
                            <i class="fas fa-plus-circle me-1"></i> Add New Category
                        </a>
                        <div id="quick_cat_box" style="display:none; margin-top:10px;">
                            <div class="input-group input-group-sm">
                                <input type="text" id="new_cat_name" class="form-control rounded-start-3"
                                    placeholder="Category name...">
                                <button type="button" id="save_cat_btn" class="btn btn-success">
                                    <i class="fas fa-check"></i> Add
                                </button>
                            </div>
                            <div id="cat_msg" class="small mt-1"></div>
                        </div>
                    </div>

                    {{-- STATUS --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select rounded-3">
                            <option value="PUBLISHED" {{ ($isEdit && $product && $product->status == 'PUBLISHED') ? 'selected' : '' }}>Published</option>
                            <option value="DRAFT"     {{ (!$isEdit || ($product && $product->status == 'DRAFT')) ? 'selected' : '' }}>Draft</option>
                            <option value="INACTIVE"  {{ ($isEdit && $product && $product->status == 'INACTIVE') ? 'selected' : '' }}>Inactive</option>
                            <option value="PENDING"   {{ ($isEdit && $product && $product->status == 'PENDING') ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>

                    <button class="btn btn-success w-100 rounded-3 py-2 fw-bold">
                        <i class="fas fa-save me-1"></i>
                        {{ $isEdit ? 'Update Medicine' : 'Save Medicine' }}
                    </button>

                </div>
            </div>

        </div>

    </div>

</form>

<script>
document.getElementById('toggle_cat_form').addEventListener('click', function(e) {
    e.preventDefault();
    var box = document.getElementById('quick_cat_box');
    box.style.display = box.style.display === 'none' ? 'block' : 'none';
    if (box.style.display === 'block') {
        document.getElementById('new_cat_name').focus();
    }
});

document.getElementById('save_cat_btn').addEventListener('click', function() {
    var name  = document.getElementById('new_cat_name').value.trim();
    var msgEl = document.getElementById('cat_msg');
    var sel   = document.getElementById('category_select');

    if (!name) {
        msgEl.innerHTML = '<span class="text-danger">Category name is required.</span>';
        return;
    }

    var btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    msgEl.innerHTML = '';

    fetch('{{ route("admin.categories.quick-add") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ name: name })
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data.success) {
            var opt = new Option(data.category.name, data.category.id, true, true);
            sel.add(opt);
            document.getElementById('new_cat_name').value = '';
            document.getElementById('quick_cat_box').style.display = 'none';
            msgEl.innerHTML = '';
        } else {
            msgEl.innerHTML = '<span class="text-danger">' + (data.message || 'Error adding category.') + '</span>';
        }
    })
    .catch(function() {
        msgEl.innerHTML = '<span class="text-danger">Request failed. Try again.</span>';
    })
    .finally(function() {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check"></i> Add';
    });
});
</script>
