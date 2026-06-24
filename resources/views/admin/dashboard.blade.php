@extends('admin.layouts.app')

@section('title', 'Dashboard — PharmaCare')

@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0"><i class="fas fa-tachometer-alt mr-2" style="color:#1F8A70;"></i>Dashboard</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
<div class="container-fluid">

    {{-- ── PRODUCT STOCK CARDS ─────────────────────────── --}}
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
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:2.2rem;font-weight:800;color:#1a1a2e;line-height:1;">{{ $totalProducts }}</div>
                        <div style="font-size:.82rem;color:#6b7280;font-weight:600;margin-top:4px;text-transform:uppercase;letter-spacing:.4px;">Total Products</div>
                        <a href="{{ route('admin.inventory.index') }}" style="font-size:.78rem;color:#2563eb;text-decoration:none;font-weight:500;">
                            View all <i class="fas fa-arrow-right" style="font-size:.65rem;"></i>
                        </a>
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
                    <div style="flex:1;min-width:0;">
                        <div style="font-size:2.2rem;font-weight:800;color:#1a1a2e;line-height:1;">{{ $inStockProducts }}</div>
                        <div style="font-size:.82rem;color:#6b7280;font-weight:600;margin-top:4px;text-transform:uppercase;letter-spacing:.4px;">In Stock</div>
                        <span style="font-size:.78rem;color:#1F8A70;font-weight:500;">
                            <i class="fas fa-circle" style="font-size:.5rem;vertical-align:middle;"></i> Available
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
                    <div style="flex:1;min-width:0;">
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
                    <div style="flex:1;min-width:0;">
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

    {{-- ── QUANTITY SUMMARY ─────────────────────────────── --}}
    <div class="d-flex align-items-center mb-3">
        <div style="width:4px;height:20px;background:#1F8A70;border-radius:2px;margin-right:10px;"></div>
        <h5 class="mb-0 font-weight-bold" style="color:#1a1a2e;">Product Quantity Summary</h5>
    </div>

    <div class="row mb-4">

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-0 h-100" style="border-radius:14px;box-shadow:0 2px 14px rgba(0,0,0,.07);">
                <div class="card-body d-flex align-items-center gap-3" style="gap:18px;">
                    <div style="width:58px;height:58px;background:linear-gradient(135deg,#1e40af,#2563eb);border-radius:13px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-cubes" style="font-size:22px;color:#fff;"></i>
                    </div>
                    <div>
                        <div style="font-size:1.85rem;font-weight:800;color:#1a1a2e;line-height:1;">{{ $totalStockQuantity ?? 0 }}</div>
                        <div style="font-size:.82rem;color:#6b7280;font-weight:500;margin-top:3px;">Total Stock Quantity</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-0 h-100" style="border-radius:14px;box-shadow:0 2px 14px rgba(0,0,0,.07);">
                <div class="card-body d-flex align-items-center" style="gap:18px;">
                    <div style="width:58px;height:58px;background:linear-gradient(135deg,#064e3b,#059669);border-radius:13px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-layer-group" style="font-size:22px;color:#fff;"></i>
                    </div>
                    <div>
                        <div style="font-size:1.85rem;font-weight:800;color:#1a1a2e;line-height:1;">{{ $inStockQuantity ?? 0 }}</div>
                        <div style="font-size:.82rem;color:#6b7280;font-weight:500;margin-top:3px;">Available Stock Quantity</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-0 h-100" style="border-radius:14px;box-shadow:0 2px 14px rgba(0,0,0,.07);">
                <div class="card-body d-flex align-items-center" style="gap:18px;">
                    <div style="width:58px;height:58px;background:linear-gradient(135deg,#78350f,#d97706);border-radius:13px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fas fa-exclamation" style="font-size:22px;color:#fff;"></i>
                    </div>
                    <div>
                        <div style="font-size:1.85rem;font-weight:800;color:#1a1a2e;line-height:1;">{{ $lowStockQuantity ?? 0 }}</div>
                        <div style="font-size:.82rem;color:#6b7280;font-weight:500;margin-top:3px;">Low Stock Quantity</div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- ── USERS SUMMARY ────────────────────────────────── --}}
    <div class="d-flex align-items-center mb-3">
        <div style="width:4px;height:20px;background:#1F8A70;border-radius:2px;margin-right:10px;"></div>
        <h5 class="mb-0 font-weight-bold" style="color:#1a1a2e;">Users Summary</h5>
    </div>

    <div class="row mb-2">

        <div class="col-lg-3 col-6 mb-3">
            <div style="background:linear-gradient(135deg,#1e40af,#2563eb);border-radius:14px;padding:22px 20px;color:#fff;box-shadow:0 4px 18px rgba(37,99,235,.35);transition:transform .2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div style="font-size:2rem;font-weight:800;line-height:1;">{{ $totalUsers }}</div>
                        <div style="font-size:.8rem;opacity:.85;margin-top:4px;font-weight:500;">Total Users</div>
                    </div>
                    <div style="width:52px;height:52px;background:rgba(255,255,255,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-users" style="font-size:22px;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6 mb-3">
            <div style="background:linear-gradient(135deg,#064e3b,#059669);border-radius:14px;padding:22px 20px;color:#fff;box-shadow:0 4px 18px rgba(5,150,105,.35);transition:transform .2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div style="font-size:2rem;font-weight:800;line-height:1;">{{ $activeUsers }}</div>
                        <div style="font-size:.8rem;opacity:.85;margin-top:4px;font-weight:500;">Active Users</div>
                    </div>
                    <div style="width:52px;height:52px;background:rgba(255,255,255,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-user-check" style="font-size:22px;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6 mb-3">
            <div style="background:linear-gradient(135deg,#7f1d1d,#dc2626);border-radius:14px;padding:22px 20px;color:#fff;box-shadow:0 4px 18px rgba(220,38,38,.35);transition:transform .2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div style="font-size:2rem;font-weight:800;line-height:1;">{{ $inactiveUsers }}</div>
                        <div style="font-size:.8rem;opacity:.85;margin-top:4px;font-weight:500;">Inactive Users</div>
                    </div>
                    <div style="width:52px;height:52px;background:rgba(255,255,255,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-user-times" style="font-size:22px;"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-6 mb-3">
            <div style="background:linear-gradient(135deg,#78350f,#d97706);border-radius:14px;padding:22px 20px;color:#fff;box-shadow:0 4px 18px rgba(217,119,6,.35);transition:transform .2s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div style="font-size:2rem;font-weight:800;line-height:1;">{{ $customerUsers }}</div>
                        <div style="font-size:.8rem;opacity:.85;margin-top:4px;font-weight:500;">Customers</div>
                    </div>
                    <div style="width:52px;height:52px;background:rgba(255,255,255,.15);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-user-tag" style="font-size:22px;"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
</section>

@endsection
