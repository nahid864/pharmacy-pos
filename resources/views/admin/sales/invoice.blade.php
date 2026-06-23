<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $sale->invoice_no }}</title>
    <style>
        /* ─── Base ───────────────────────────────── */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 13px;
            color: #222;
            background: #f5f6f8;
        }
        .invoice-wrapper {
            max-width: 760px;
            margin: 30px auto;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 18px rgba(0,0,0,.1);
            overflow: hidden;
        }
        /* ─── Print button bar ───────────────────── */
        .no-print {
            background: #1a7a3e;
            padding: 12px 24px;
            text-align: right;
        }
        .no-print a { color: #fff; text-decoration: none; font-size: 13px; margin-left: 12px; }
        .no-print button {
            background: #fff;
            color: #1a7a3e;
            border: none;
            padding: 8px 22px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .no-print button:hover { background: #e8f5e9; }
        /* ─── Invoice body ───────────────────────── */
        .invoice-body { padding: 36px 40px; }
        /* ─── Header ─────────────────────────────── */
        .invoice-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 28px; }
        .shop-info h1 { font-size: 1.6rem; font-weight: 800; color: #1a7a3e; margin-bottom: 4px; }
        .shop-info p  { font-size: 12px; color: #555; line-height: 1.6; }
        .shop-logo { max-height: 70px; max-width: 160px; object-fit: contain; }
        .invoice-meta { text-align: right; }
        .invoice-meta h2 { font-size: 1.3rem; font-weight: 700; color: #333; letter-spacing: .5px; margin-bottom: 8px; }
        .invoice-meta table { margin-left: auto; font-size: 12px; }
        .invoice-meta td { padding: 2px 0 2px 16px; }
        .invoice-meta td:first-child { color: #888; text-align: left; }
        .invoice-meta td:last-child  { font-weight: 600; text-align: right; }
        /* ─── Divider ─────────────────────────────── */
        .divider { border: none; border-top: 2px solid #1a7a3e; margin: 20px 0; }
        /* ─── Customer / Info box ────────────────── */
        .info-box { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .info-box .block { font-size: 12px; }
        .info-box .block strong { display: block; font-size: 11px; text-transform: uppercase; color: #888; letter-spacing: .5px; margin-bottom: 4px; }
        /* ─── Items table ────────────────────────── */
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .items-table th {
            background: #1a7a3e;
            color: #fff;
            padding: 9px 10px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
        }
        .items-table th.text-right, .items-table td.text-right { text-align: right; }
        .items-table th.text-center, .items-table td.text-center { text-align: center; }
        .items-table tbody tr:nth-child(even) { background: #f9fafb; }
        .items-table td { padding: 8px 10px; border-bottom: 1px solid #eee; font-size: 12.5px; }
        /* ─── Totals ─────────────────────────────── */
        .totals-section { display: flex; justify-content: flex-end; }
        .totals-table { width: 260px; font-size: 13px; }
        .totals-table td { padding: 5px 0; }
        .totals-table td:last-child { text-align: right; }
        .totals-table .total-row td { font-size: 15px; font-weight: 800; border-top: 2px solid #1a7a3e; padding-top: 8px; color: #1a7a3e; }
        .totals-table .dim { color: #888; }
        /* ─── Footer ─────────────────────────────── */
        .invoice-footer { text-align: center; margin-top: 32px; padding-top: 16px; border-top: 1px dashed #ccc; font-size: 12px; color: #888; }
        .invoice-footer strong { color: #444; }
        /* ─── Payment Badge ──────────────────────── */
        .payment-badge { display: inline-block; background: #e8f5e9; color: #1a7a3e; border-radius: 12px; padding: 2px 10px; font-size: 11px; font-weight: 700; border: 1px solid #a5d6a7; }

        @verbatim
        /* ─── PRINT CSS ───────────────────────────── */
        @media print {
            body { background: #fff; font-size: 12px; }
            .no-print { display: none !important; }
            .invoice-wrapper {
                box-shadow: none;
                margin: 0;
                border-radius: 0;
                max-width: 100%;
            }
            .invoice-body { padding: 20px; }
            .items-table th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }

        /* ─── 80mm thermal narrow mode ──────────────
           Add ?format=80mm to URL or set class on wrapper to activate */
        @media print and (max-width: 80mm) {
            .invoice-header { flex-direction: column; }
            .invoice-meta   { text-align: left; margin-top: 10px; }
            .info-box        { flex-direction: column; }
            .totals-section  { justify-content: flex-start; }
            .totals-table    { width: 100%; }
        }
        @endverbatim
    </style>
</head>
<body>

<div class="invoice-wrapper">

    {{-- ── Print bar ── --}}
    <div class="no-print">
        <a href="{{ route('admin.sales.show', $sale->id) }}">← Back to Summary</a>
        <a href="{{ route('admin.sales.index') }}">All Sales</a>
        <button onclick="window.print()">🖨 Print Invoice</button>
    </div>

    {{-- ── Invoice body ── --}}
    <div class="invoice-body">

        {{-- Header --}}
        <div class="invoice-header">
            <div class="shop-info">
                @if(!empty($shop['logo']) && file_exists(public_path($shop['logo'])))
                    <img src="{{ asset($shop['logo']) }}" class="shop-logo" alt="{{ $shop['name'] }}">
                @else
                    <h1>{{ $shop['name'] }}</h1>
                @endif
                @if(!empty($shop['logo']) && file_exists(public_path($shop['logo'])))<div style="font-size:1.15rem;font-weight:800;color:#1a7a3e;margin-top:4px;">{{ $shop['name'] }}</div>@endif
                <p>
                    @if($shop['address']){{ $shop['address'] }}<br>@endif
                    @if($shop['phone'])<span>📞 {{ $shop['phone'] }}</span>@endif
                    @if($shop['phone'] && $shop['email']) &nbsp;|&nbsp; @endif
                    @if($shop['email'])<span>✉ {{ $shop['email'] }}</span>@endif
                </p>
                @if(!empty($shop['vat_trade_license']))
                    <p style="font-size:11px;color:#aaa">License: {{ $shop['vat_trade_license'] }}</p>
                @endif
            </div>

            <div class="invoice-meta">
                <h2>INVOICE</h2>
                <table>
                    <tr><td>Invoice No</td><td>{{ $sale->invoice_no }}</td></tr>
                    <tr><td>Date</td><td>{{ $sale->created_at->format('d M Y') }}</td></tr>
                    <tr><td>Time</td><td>{{ $sale->created_at->format('h:i A') }}</td></tr>
                    <tr><td>Served by</td>
                        <td>{{ $sale->creator ? $sale->creator->first_name . ' ' . $sale->creator->last_name : 'Staff' }}</td>
                    </tr>
                    @if($sale->payment_method)
                    <tr>
                        <td>Payment</td>
                        <td><span class="payment-badge">{{ ucfirst($sale->payment_method) }}</span></td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>

        <hr class="divider">

        {{-- Customer / Bill To --}}
        <div class="info-box">
            <div class="block">
                <strong>Bill To</strong>
                {{ $sale->customer_name ?: 'Walk-in Customer' }}<br>
                @if($sale->customer_mobile)
                    📞 {{ $sale->customer_mobile }}
                @endif
            </div>
            @if($sale->note)
            <div class="block">
                <strong>Note</strong>
                {{ $sale->note }}
            </div>
            @endif
        </div>

        {{-- Items --}}
        <table class="items-table">
            <thead>
                <tr>
                    <th width="32">#</th>
                    <th>Medicine / Product</th>
                    <th width="55">SKU</th>
                    <th width="80" class="text-right">Unit Price</th>
                    <th width="50" class="text-center">Qty</th>
                    <th width="90" class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td class="dim">{{ $item->sku ?: '—' }}</td>
                    <td class="text-right">৳ {{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-right"><strong>৳ {{ number_format($item->line_total, 2) }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totals --}}
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td class="dim">Subtotal</td>
                    <td>৳ {{ number_format($sale->subtotal, 2) }}</td>
                </tr>
                @if($sale->discount_amount > 0)
                <tr>
                    <td class="dim">
                        Discount
                        @if($sale->discount_type === 'percent')({{ $sale->discount_value }}%)@endif
                    </td>
                    <td style="color:#c0392b">− ৳ {{ number_format($sale->discount_amount, 2) }}</td>
                </tr>
                @endif
                @if($sale->commission_amount > 0)
                <tr>
                    <td class="dim">
                        Commission
                        @if($sale->commission_type === 'percent')({{ $sale->commission_value }}%)@endif
                    </td>
                    <td style="color:#c0392b">− ৳ {{ number_format($sale->commission_amount, 2) }}</td>
                </tr>
                @endif
                <tr class="total-row">
                    <td>Grand Total</td>
                    <td>৳ {{ number_format($sale->total, 2) }}</td>
                </tr>
                @if($sale->paid)
                <tr>
                    <td class="dim">Paid</td>
                    <td>৳ {{ number_format($sale->paid, 2) }}</td>
                </tr>
                @if($sale->paid >= $sale->total)
                <tr>
                    <td class="dim">Change</td>
                    <td>৳ {{ number_format($sale->paid - $sale->total, 2) }}</td>
                </tr>
                @endif
                @endif
            </table>
        </div>

        {{-- Footer --}}
        <div class="invoice-footer">
            @if($shop['invoice_footer_note'])
                <p><strong>{{ $shop['invoice_footer_note'] }}</strong></p>
            @endif
            @if($shop['website'])
                <p style="margin-top:4px">🌐 {{ $shop['website'] }}</p>
            @endif
            <p style="margin-top:8px;font-size:11px;color:#bbb">
                {{ $shop['name'] }} &mdash; {{ $sale->created_at->format('Y') }}
            </p>
        </div>

    </div>{{-- /invoice-body --}}
</div>{{-- /invoice-wrapper --}}

<script>
    // Auto-open print dialog when this page loads (can be disabled if unwanted)
    // window.onload = function() { window.print(); };
</script>
</body>
</html>
