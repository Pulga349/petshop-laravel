<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Ventas</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; color: #1f2937; margin: 0; padding: 24px; font-size: 12px; }
        h1 { font-size: 20px; margin: 0 0 4px; }
        .subtitle { color: #6b7280; margin: 0 0 16px; font-size: 11px; }
        .meta { margin-bottom: 20px; font-size: 11px; color: #374151; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .summary td { border: 1px solid #e5e7eb; padding: 8px 12px; }
        .summary .label { background: #f3f4f6; font-weight: bold; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #111827; color: #ffffff; text-align: left; padding: 8px 10px; font-size: 11px; }
        table.data td { border: 1px solid #e5e7eb; padding: 7px 10px; }
        table.data tr:nth-child(even) td { background: #f9fafb; }
        .right { text-align: right; }
        .total-row td { font-weight: bold; background: #f3f4f6 !important; }
        .footer { margin-top: 24px; font-size: 10px; color: #9ca3af; text-align: center; }
    </style>
</head>
<body>
    <h1>Reporte de Ventas</h1>
    <p class="subtitle">PetShop — generado el {{ now()->format('d/m/Y H:i') }}</p>

    @php
        $filtersText = [];
        if ($filters['from'] !== '') { $filtersText[] = 'Desde: ' . \Carbon\Carbon::parse($filters['from'])->format('d/m/Y'); }
        if ($filters['to'] !== '') { $filtersText[] = 'Hasta: ' . \Carbon\Carbon::parse($filters['to'])->format('d/m/Y'); }
        $client = $clients->firstWhere('id', $filters['client_id']);
        if ($client) { $filtersText[] = 'Cliente: ' . $client->name; }
        $category = $categories->firstWhere('id', $filters['category_id']);
        if ($category) { $filtersText[] = 'Categoría: ' . $category->name; }
    @endphp

    <p class="meta">
        Filtros: {{ count($filtersText) ? implode(' · ', $filtersText) : 'Todos' }}
    </p>

    <table class="summary">
        <tr>
            <td class="label">Ventas</td>
            <td>{{ $totals['count'] }}</td>
            <td class="label">Total vendido</td>
            <td>${{ number_format($totals['subtotal'] ?? 0, 2) }}</td>
            <td class="label">IVA</td>
            <td>${{ number_format($totals['iva'] ?? 0, 2) }}</td>
            <td class="label">Descuentos</td>
            <td>${{ number_format($totals['discount'] ?? 0, 2) }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Pago</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sales as $sale)
                <tr>
                    <td>#VTA-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $sale->client->name ?? 'Consumidor Final' }}</td>
                    <td>{{ \Carbon\Carbon::parse($sale->date)->format('d/m/Y H:i') }}</td>
                    <td>{{ config('payment_methods')[$sale->payment_method] ?? ($sale->payment_method ? ucfirst($sale->payment_method) : '—') }}</td>
                    <td class="right">${{ number_format($sale->total ?? 0, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Sin ventas que coincidan con los filtros.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">PetShop — Reporte generado automáticamente.</p>
</body>
</html>
