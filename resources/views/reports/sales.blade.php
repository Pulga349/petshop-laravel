@extends('layouts.app')

@section('header')
    <div class="page-heading">
        <div>
            <h1>Reporte de Ventas</h1>
            <p>Analiza tus ventas por período, cliente y categoría, y exporta a PDF.</p>
        </div>
        <a href="{{ route('reports.sales.pdf', request()->query()) }}" class="btn-primary">
            <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i>Descargar PDF
        </a>
    </div>
@endsection

@section('content')
<div class="space-y-5">
    {{-- Filtros --}}
    <form method="GET" action="{{ route('reports.sales') }}" class="surface flex flex-wrap items-end gap-4 p-5">
        <div>
            <label for="from" class="field-label">Desde</label>
            <input type="date" id="from" name="from" value="{{ $filters['from'] }}" class="field-control">
        </div>
        <div>
            <label for="to" class="field-label">Hasta</label>
            <input type="date" id="to" name="to" value="{{ $filters['to'] }}" class="field-control">
        </div>
        <div>
            <label for="client_id" class="field-label">Cliente</label>
            <select id="client_id" name="client_id" class="field-control">
                <option value="">Todos los clientes</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected($filters['client_id'] == $client->id)>{{ $client->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="category_id" class="field-label">Categoría</label>
            <select id="category_id" name="category_id" class="field-control">
                <option value="">Todas las categorías</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected($filters['category_id'] == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary"><i class="bi bi-funnel" aria-hidden="true"></i>Filtrar</button>
        <a href="{{ route('reports.sales') }}" class="btn-secondary">Limpiar</a>
    </form>

    {{-- Resumen --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="surface p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Ventas</p>
            <p class="mt-1 text-2xl font-bold text-white">{{ $totals['count'] }}</p>
        </div>
        <div class="surface p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Total vendido</p>
            <p class="mt-1 text-2xl font-bold text-white">${{ number_format($totals['subtotal'] ?? 0, 2) }}</p>
        </div>
        <div class="surface p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">IVA</p>
            <p class="mt-1 text-2xl font-bold text-white">${{ number_format($totals['iva'] ?? 0, 2) }}</p>
        </div>
        <div class="surface p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Descuentos</p>
            <p class="mt-1 text-2xl font-bold text-white">${{ number_format($totals['discount'] ?? 0, 2) }}</p>
        </div>
    </div>

    {{-- Tabla de resultados --}}
    <div class="table-shell">
        <div class="overflow-x-auto">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Pago</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                        <tr>
                            <td><span class="font-mono text-xs text-neutral-400">#VTA-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</span></td>
                            <td class="font-semibold text-white">{{ $sale->client->name ?? 'Consumidor Final' }}</td>
                            <td class="text-neutral-400">{{ \Carbon\Carbon::parse($sale->date)->format('d/m/Y H:i') }}</td>
                            <td class="text-neutral-400">{{ config('payment_methods')[$sale->payment_method] ?? ($sale->payment_method ? ucfirst($sale->payment_method) : '—') }}</td>
                            <td class="text-right font-mono font-semibold text-white">${{ number_format($sale->total ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-14 text-center">
                                <i class="bi bi-file-earmark-text mb-3 block text-3xl text-neutral-400" aria-hidden="true"></i>
                                <p class="font-semibold text-white">Sin resultados</p>
                                <p class="mt-1 text-sm text-neutral-400">No hay ventas que coincidan con los filtros seleccionados.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
