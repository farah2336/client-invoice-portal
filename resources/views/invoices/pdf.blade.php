<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1A1A1A; }
        .header { margin-bottom: 24px; border-bottom: 1px solid #E5DEC9; padding-bottom: 12px; }
        .title { font-size: 20px; font-weight: bold; margin: 0; }
        .meta { color: #5C554E; font-size: 11px; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border-bottom: 1px solid #EAE2D3; padding: 8px; text-align: left; }
        th { background-color: #F2ECE1; font-weight: bold; }
        .text-right { text-align: right; }
        .totals { width: 240px; margin-left: auto; margin-top: 16px; }
        .totals td { border: none; padding: 4px 8px; }
        .grand-total { font-weight: bold; border-top: 1px solid #1A1A1A; }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">Invoice {{ $invoice->invoice_number }}</p>
        <p class="meta">
            Status: {{ strtoupper($invoice->status) }} |
            Issue Date: {{ optional($invoice->issue_date)->format('M d, Y') ?? '—' }} |
            Due Date: {{ optional($invoice->due_date)->format('M d, Y') ?? '—' }}
        </p>
    </div>

    <p><strong>Billed To:</strong> {{ $invoice->client->name ?? '—' }}</p>
    @if(!empty($invoice->client?->company))
        <p>{{ $invoice->client->company }}</p>
    @endif
    @if(!empty($invoice->client?->email))
        <p>{{ $invoice->client->email }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Unit Price</th>
                <th class="text-right">Line Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="text-right">{{ number_format($item->quantity, 2) }}</td>
                    <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                    <td class="text-right">{{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td>Subtotal:</td>
            <td class="text-right">{{ number_format($invoice->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td>Tax:</td>
            <td class="text-right">{{ number_format($invoice->tax_amount, 2) }}</td>
        </tr>
        <tr class="grand-total">
            <td>Total:</td>
            <td class="text-right">{{ number_format($invoice->total_amount, 2) }}</td>
        </tr>
    </table>

    @if(!empty($invoice->notes))
        <p style="margin-top: 20px;"><strong>Notes:</strong><br>{{ $invoice->notes }}</p>
    @endif
</body>
</html>