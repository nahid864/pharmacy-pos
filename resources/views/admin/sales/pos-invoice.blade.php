<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS Receipt — {{ $sale->invoice_no }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            padding: 20px 0;
        }

        .receipt-wrapper {
            width: 300px;
            background: #fff;
            padding: 14px 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.15);
        }

        /* ── Print button bar ── */
        .no-print {
            width: 300px;
            background: #1a7a3e;
            padding: 8px 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0;
        }
        .no-print a { color: #fff; text-decoration: none; font-size: 12px; font-family: Arial, sans-serif; }
        .no-print button {
            background: #fff;
            color: #1a7a3e;
            border: none;
            padding: 5px 14px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            border-radius: 3px;
            font-family: Arial, sans-serif;
        }

        /* ── Header ── */
        .shop-name {
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }
        .shop-meta {
            text-align: center;
            font-size: 10px;
            line-height: 1.6;
            color: #444;
        }

        /* ── Dividers ── */
        .dashed { border: none; border-top: 1px dashed #999; margin: 6px 0; }
        .solid  { border: none; border-top: 1px solid #333; margin: 6px 0; }
        .double { border: none; border-top: 3px double #333; margin: 6px 0; }

        /* ── Invoice meta ── */
        .meta-row { display: flex; justify-content: space-between; font-size: 11px; margin: 2px 0; }
        .meta-row .label { color: #555; }

        /* ── Items table ── */
        .items-table { width: 100%; border-collapse: collapse; margin: 4px 0; }
        .items-table th {
            font-size: 10px;
            text-transform: uppercase;
            border-bottom: 1px solid #333;
            padding: 3px 2px;
            text-align: left;
        }
        .items-table th.r, .items-table td.r { text-align: right; }
        .items-table td {
            font-size: 11px;
            padding: 3px 2px;
            border-bottom: 1px dashed #ddd;
            vertical-align: top;
        }
        .item-name { font-size: 11px; }
        .item-sub  { font-size: 10px; color: #666; }

        /* ── Totals ── */
        .totals-section { margin-top: 4px; }
        .total-row { display: flex; justify-content: space-between; font-size: 11px; padding: 2px 0; }
        .total-row.bold { font-weight: bold; font-size: 13px; }
        .total-row .dim { color: #666; }

        /* ── Footer ── */
        .receipt-footer { text-align: center; font-size: 10px; color: #666; margin-top: 6px; line-height: 1.6; }
        .receipt-footer strong { color: #333; }

        /* ── PRINT ── */
        @verbatim
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .receipt-wrapper {
                width: 72mm;
                box-shadow: none;
                padding: 4mm 3mm;
            }
        }
        @endverbatim
    </style>
</head>
<body>

{{-- Print bar --}}
<div class="no-print">
    <a href="{{ route('admin.sales.show', $sale->id) }}">← Back</a>
    <button onclick="window.print()">🖨 Print</button>
</div>

<div class="receipt-wrapper">

    {{-- Shop Header --}}
    <div class="shop-name">{{ $shop['name'] }}</div>
    <div class="shop-meta">
        @if($shop['address']){{ $shop['address'] }}<br>@endif
        @if($shop['phone'])📞 {{ $shop['phone'] }}@endif
        @if($shop['phone'] && $shop['email']) | @endif
        @if($shop['email']){{ $shop['email'] }}@endif
    </div>

    <hr class="solid">

    {{-- Invoice Meta --}}
    <div class="meta-row">
        <span class="label">Invoice No:</span>
        <span><strong>{{ $sale->invoice_no }}</strong></span>
    </div>
    <div class="meta-row">
        <span class="label">Date:</span>
        <span>{{ $sale->created_at->format('d/m/Y h:i A') }}</span>
    </div>
    <div class="meta-row">
        <span class="label">Served by:</span>
        <span>{{ $sale->creator ? $sale->creator->first_name . ' ' . $sale->creator->last_name : 'Staff' }}</span>
    </div>
    @if($sale->customer_name)
    <div class="meta-row">
        <span class="label">Customer:</span>
        <span>{{ $sale->customer_name }}@if($sale->customer_mobile) / {{ $sale->customer_mobile }}@endif</span>
    </div>
    @endif
    @if($sale->payment_method)
    <div class="meta-row">
        <span class="label">Payment:</span>
        <span>{{ ucfirst($sale->payment_method) }}</span>
    </div>
    @endif

    <hr class="dashed">

    {{-- Items --}}
    <table class="items-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Item</th>
                <th class="r">Qty</th>
                <th class="r">Price</th>
                <th class="r">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div class="item-name">{{ $item->product_name }}</div>
                    @if($item->sku)<div class="item-sub">{{ $item->sku }}</div>@endif
                </td>
                <td class="r">{{ $item->quantity }}</td>
                <td class="r">{{ number_format($item->unit_price, 2) }}</td>
                <td class="r"><strong>{{ number_format($item->line_total, 2) }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr class="dashed">

    {{-- Totals --}}
    <div class="totals-section">
        <div class="total-row">
            <span class="dim">Subtotal</span>
            <span>৳ {{ number_format($sale->subtotal, 2) }}</span>
        </div>

        @if($sale->discount_amount > 0)
        <div class="total-row">
            <span class="dim">Discount{{ $sale->discount_type === 'percent' ? ' ('.$sale->discount_value.'%)' : '' }}</span>
            <span style="color:#c0392b">- ৳ {{ number_format($sale->discount_amount, 2) }}</span>
        </div>
        @endif

        @if($sale->commission_amount > 0)
        <div class="total-row">
            <span class="dim">Commission{{ $sale->commission_type === 'percent' ? ' ('.$sale->commission_value.'%)' : '' }}</span>
            <span style="color:#c0392b">- ৳ {{ number_format($sale->commission_amount, 2) }}</span>
        </div>
        @endif

        <hr class="solid">

        <div class="total-row bold">
            <span>TOTAL</span>
            <span>৳ {{ number_format($sale->total, 2) }}</span>
        </div>

        @if($sale->paid)
        <div class="total-row">
            <span class="dim">Paid</span>
            <span>৳ {{ number_format($sale->paid, 2) }}</span>
        </div>
        @if($sale->paid >= $sale->total)
        <div class="total-row">
            <span class="dim">Change</span>
            <span>৳ {{ number_format($sale->paid - $sale->total, 2) }}</span>
        </div>
        @endif
        @endif
    </div>

    @if($sale->note)
    <hr class="dashed">
    <div style="font-size:10px;color:#555;">Note: {{ $sale->note }}</div>
    @endif

    <hr class="double">

    {{-- Footer --}}
    <div class="receipt-footer">
        @if($shop['invoice_footer_note'])
            <strong>{{ $shop['invoice_footer_note'] }}</strong><br>
        @endif
        Thank you for your purchase!<br>
        <span>{{ $shop['name'] }} &mdash; {{ $sale->created_at->format('Y') }}</span>
    </div>

</div>

<script>
    // Uncomment to auto-print on load:
    // window.onload = function() { window.print(); };
</script>
</body>
</html>
