@extends('layouts.app')

@section('content')
<div class="mx-auto flex items-start justify-center py-2" style="min-height: calc(100vh - 8rem - var(--dock-offset, 0rem));">

    <!-- Modal Container -->
    <div class="w-full max-w-6xl">
        <div class="form-panel flex flex-col" style="max-height: calc(100vh - 9rem - var(--dock-offset, 0rem));">

            <!-- Sticky Header with Close Button -->
            <div class="flex shrink-0 items-center justify-between border-b border-line p-6 pb-4">
                <h2 class="text-xl font-bold tracking-tight text-white">Editar Venta</h2>
                <a href="{{ route('sales.index') }}" class="icon-button" title="Cerrar">
                    <i class="bi bi-x-lg"></i>
                </a>
            </div>

            <form action="{{ route('sales.update', $sale) }}" method="POST" id="saleForm" class="flex min-h-0 flex-1 flex-col">
                @csrf
                @method('PUT')

                <!-- Scrollable Body -->
                <div class="min-h-0 flex-1 overflow-y-auto">
                    <section class="form-section">
                        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                            <!-- Client -->
                            <div class="md:col-span-2">
                                <label for="client_id" class="field-label">Cliente <span class="required">*</span></label>
                                <select name="client_id" id="client_id" required class="field-control appearance-none">
                                    <option value="">Seleccionar cliente...</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" data-discount="{{ $discounts[strtolower($client->tier ?? 'Bronze')] ?? 0 }}" {{ old('client_id', $sale->client_id) == $client->id ? 'selected' : '' }}>{{ $client->name }} · {{ $client->tier ?? 'Bronze' }}</option>
                                    @endforeach
                                </select>
                                @error('client_id')<p class="field-error">{{ $message }}</p>@enderror
                            </div>

                            <!-- Date -->
                            <div>
                                <label for="sale_date" class="field-label">Fecha de venta <span class="required">*</span></label>
                                <input id="sale_date" type="date" name="date" value="{{ old('date', $sale->date) }}" required
                                       class="field-control">
                                @error('date')<p class="field-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </section>

                    <!-- Items Section -->
                    <section class="form-section">
                        <div class="mb-4 flex items-center justify-between gap-4">
                            <h3>Detalles de la Transacción</h3>
                            <button type="button" id="addItem" class="btn-secondary">
                                <i class="bi bi-cart-plus" aria-hidden="true"></i> Añadir Ítem
                            </button>
                        </div>

                        <div id="itemsContainer" class="space-y-3">
                            @foreach($sale->details as $index => $detail)
                                <div class="item-row grid grid-cols-12 items-end gap-3 border border-line bg-surface-raised p-4 transition-colors hover:bg-surface-hover group">
                                    <div class="col-span-12 md:col-span-5">
                                        <label class="field-label">Selección de Inventario</label>
                                        <select name="items[{{ $index }}][product_id]" class="product-select field-control appearance-none" required>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" {{ old('items.' . $index . '.product_id', $detail->product_id) == $product->id ? 'selected' : '' }} data-stock="{{ $product->getStock() }}" data-price="{{ $product->sale_price }}">{{ $product->name }} (Stock: {{ $product->getStock() }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-span-4 md:col-span-2">
                                        <label class="field-label">Cant.</label>
                                        <input type="number" name="items[{{ $index }}][quantity]" min="1" value="{{ old('items.' . $index . '.quantity', $detail->quantity) }}" class="quantity-input field-control font-mono" required>
                                    </div>
                                    <div class="col-span-4 md:col-span-2">
                                        <label class="field-label">P. Unitario</label>
                                        <input type="number" name="items[{{ $index }}][unit_price]" step="0.01" min="0" value="{{ old('items.' . $index . '.unit_price', $detail->unit_price) }}" class="unit-price-input field-control font-mono" required placeholder="0.00">
                                    </div>
                                    <div class="col-span-3 md:col-span-2">
                                        <label class="field-label text-right">Subtotal</label>
                                        <div class="subtotal-display px-1 py-2 text-right font-mono text-sm font-semibold text-white">${{ number_format(old('items.' . $index . '.unit_price', $detail->unit_price) * old('items.' . $index . '.quantity', $detail->quantity), 2) }}</div>
                                    </div>
                                    <div class="col-span-1">
                                        <button type="button" class="remove-item btn-danger h-11 w-full px-0">
                                <i class="bi bi-trash text-xs" aria-hidden="true"></i><span class="sr-only">Eliminar ítem</span>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                            @if($sale->details->isEmpty())
                                <div class="js-empty-items py-4 text-center text-sm italic text-neutral-400">No hay ítems. Agregue al menos uno.</div>
                            @endif
                        </div>

                        @error('items')
                            <p class="field-error mt-3">{{ $message }}</p>
                        @enderror
                    </section>
                </div>

                <!-- Sticky Footer -->
                <div class="form-actions">
                    <div class="sm:mr-auto">
                        <div class="flex flex-wrap items-baseline gap-x-6 gap-y-1">
                            <span class="flex items-baseline gap-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Bruto</span>
                                <span id="grossDisplay" class="font-mono text-sm font-semibold text-white">$0.00</span>
                            </span>
                            <span class="flex items-baseline gap-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Descuento <span id="discountPctDisplay" class="font-mono">0%</span></span>
                                <span id="discountDisplay" class="font-mono text-sm font-semibold text-white">-$0.00</span>
                            </span>
                            <span class="flex items-baseline gap-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-neutral-400">IVA incluido</span>
                                <span id="ivaDisplay" class="font-mono text-sm font-semibold text-white">$0.00</span>
                            </span>
                            <span class="flex items-baseline gap-2">
                                <span class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Total</span>
                                <span id="totalDisplay" class="font-mono text-3xl font-bold text-white">$0.00</span>
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-neutral-400">Los precios ya incluyen IVA; el descuento se aplica según el nivel del cliente.</p>
                    </div>

                    <div class="flex w-full items-center gap-3 sm:w-auto">
                        <a href="{{ route('sales.index') }}" class="btn-secondary flex-1 sm:flex-none">
                            Abortar
                        </a>
                        <button type="submit" class="btn-primary flex-1 sm:flex-none">
                            Actualizar Venta
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Hidden template for items -->
<template id="itemTemplate">
    <div class="item-row grid grid-cols-12 items-end gap-3 border border-line bg-surface-raised p-4 transition-colors hover:bg-surface-hover group">
        <div class="col-span-12 md:col-span-5">
            <label class="field-label">Selección de Inventario</label>
            <select name="items[__INDEX__][product_id]" class="product-select field-control appearance-none" required>
                <option value="">Buscar producto...</option>
                @foreach($products as $product)
                    <option value="{{ $product->id }}" data-stock="{{ $product->getStock() }}" data-price="{{ $product->sale_price }}">{{ $product->name }} (Stock: {{ $product->getStock() }})</option>
                @endforeach
            </select>
        </div>
        <div class="col-span-4 md:col-span-2">
            <label class="field-label">Cant.</label>
            <input type="number" name="items[__INDEX__][quantity]" min="1" value="1" class="quantity-input field-control font-mono" required>
        </div>
        <div class="col-span-4 md:col-span-2">
            <label class="field-label">P. Unitario</label>
            <input type="number" name="items[__INDEX__][unit_price]" step="0.01" min="0" class="unit-price-input field-control font-mono" required placeholder="0.00">
        </div>
        <div class="col-span-3 md:col-span-2">
            <label class="field-label text-right">Subtotal</label>
            <div class="subtotal-display px-1 py-2 text-right font-mono text-sm font-semibold text-white">$0.00</div>
        </div>
        <div class="col-span-1">
            <button type="button" class="remove-item btn-danger h-11 w-full px-0">
                <i class="bi bi-trash text-xs"></i>
            </button>
        </div>
    </div>
</template>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let itemCount = {{ $sale->details->count() }};
        const itemsContainer = document.getElementById('itemsContainer');
        const addItemBtn = document.getElementById('addItem');
        const clientSelect = document.getElementById('client_id');
        const grossDisplay = document.getElementById('grossDisplay');
        const discountDisplay = document.getElementById('discountDisplay');
        const discountPctDisplay = document.getElementById('discountPctDisplay');
        const ivaDisplay = document.getElementById('ivaDisplay');
        const totalDisplay = document.getElementById('totalDisplay');
        const ivaRate = {{ (float) $ivaRate }};

        function money(value) {
            return '$' + value.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
        }

        function selectedDiscountPct() {
            const option = clientSelect.options[clientSelect.selectedIndex];
            return option && option.value ? (parseFloat(option.dataset.discount) || 0) : 0;
        }

        function addItem() {
            const template = document.getElementById('itemTemplate').innerHTML;
            const html = template.replace(/__INDEX__/g, itemCount);
            itemsContainer.querySelector('.js-empty-items')?.remove();
            itemsContainer.insertAdjacentHTML('beforeend', html);

            const newRow = itemsContainer.lastElementChild;
            setupRowEvents(newRow);
            itemCount++;
            updateTotal();
        }

        function setupRowEvents(row) {
            const productSelect = row.querySelector('.product-select');
            const quantityInput = row.querySelector('.quantity-input');
            const priceInput = row.querySelector('.unit-price-input');
            const removeBtn = row.querySelector('.remove-item');

            productSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value) {
                    const price = selectedOption.dataset.price || 0;
                    const stock = parseInt(selectedOption.dataset.stock) || 0;
                    priceInput.value = price;
                    quantityInput.max = stock;
                }
                updateTotal();
            });

            quantityInput.addEventListener('input', updateTotal);
            priceInput.addEventListener('input', updateTotal);

            removeBtn.addEventListener('click', function() {
                row.remove();
                updateTotal();
            });
        }

        function updateTotal() {
            let gross = 0;
            document.querySelectorAll('.item-row').forEach(row => {
                const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
                const unitPrice = parseFloat(row.querySelector('.unit-price-input').value) || 0;
                const subtotal = quantity * unitPrice;
                row.querySelector('.subtotal-display').textContent = money(subtotal);
                gross += subtotal;
            });

            // Mirrors SaleController::update: subtotal - tier discount, VAT included.
            const discountPct = selectedDiscountPct();
            const discount = Math.round(gross * discountPct / 100 * 100) / 100;
            const total = Math.round((gross - discount) * 100) / 100;
            const iva = ivaRate > 0 ? Math.round(total * ivaRate / (100 + ivaRate) * 100) / 100 : 0;

            grossDisplay.textContent = money(gross);
            discountPctDisplay.textContent = discountPct + '%';
            discountDisplay.textContent = '-' + money(discount);
            ivaDisplay.textContent = money(iva);
            totalDisplay.textContent = money(total);
        }

        addItemBtn.addEventListener('click', addItem);
        clientSelect.addEventListener('change', updateTotal);

        // Setup events on existing rows
        document.querySelectorAll('.item-row').forEach(setupRowEvents);

        // Initial total calculation
        updateTotal();
    });
</script>
@endpush
@endsection
