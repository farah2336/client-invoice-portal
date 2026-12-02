@extends('layouts.app')

@section('page-title', 'Edit Invoice ' . $invoice->invoice_number)
@section('page-subtitle', 'Update invoice details, billing dates, status, and line items.')

@section('content')
    <div class="max-w-7xl">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-[#1A1A1A] tracking-tight">Edit Invoice</h1>
                <p class="text-sm text-[#5C554E] mt-1">Update details for {{ $invoice->invoice_number }} below.</p>
            </div>
            {{-- <a href="{{ route('invoices.index') }}"
               class="inline-flex items-center px-4 py-2 rounded-lg bg-[#1A1A1A] text-[#FAF8F5] text-sm font-medium hover:bg-[#2E2A26] transition">
                &larr; Back to Invoices
            </a> --}}
            <a href="{{ route('invoices.index') }}"
                    style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; text-decoration: none; transition: transform 0.25s ease, box-shadow 0.25s ease;"
                    onmouseenter="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                    onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                        <span class="swipe-bg"
                            style="position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                        <span style="position: relative; z-index: 1;">&larr;  Back to Invoices</span>
            </a>
        </div>

        <form action="{{ route('invoices.update', $invoice) }}" method="POST" id="invoice-edit-form" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="client_id" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                    Client <span class="text-[#8B5E34]">*</span>
                </label>
                <select id="client_id" name="client_id" required
                        class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                    <option value="">Select a client</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}" {{ old('client_id', $invoice->client_id) == $client->id ? 'selected' : '' }}>
                            {{ $client->name }}{{ $client->company ? ' (' . $client->company . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('client_id')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="invoice_number" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                    Invoice Number <span class="text-[#8B5E34]">*</span>
                </label>
                <input type="text" id="invoice_number" name="invoice_number"
                       value="{{ old('invoice_number', $invoice->invoice_number) }}" required
                       class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                @error('invoice_number')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                    Status
                </label>
                <select id="status" name="status"
                        class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                    @foreach(['draft' => 'Draft', 'sent' => 'Sent', 'paid' => 'Paid', 'overdue' => 'Overdue'] as $val => $label)
                        <option value="{{ $val }}" {{ old('status', $invoice->status) === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="issue_date" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Issue Date <span class="text-[#8B5E34]">*</span>
                    </label>
                    <input type="date" id="issue_date" name="issue_date"
                           value="{{ old('issue_date', optional($invoice->issue_date)->format('Y-m-d')) }}" required
                           class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                    @error('issue_date')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Due Date
                    </label>
                    <input type="date" id="due_date" name="due_date"
                           value="{{ old('due_date', optional($invoice->due_date)->format('Y-m-d')) }}"
                           class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                    @error('due_date')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Line Items --}}
            <div class="pt-2 space-y-3">
                <div class="flex items-center justify-between">
                    <label class="block text-sm font-medium text-[#1A1A1A]">
                        Line Items <span class="text-[#8B5E34]">*</span>
                    </label>
                    {{-- <button type="button" id="add-item-btn"
                            class="px-3.5 py-1.5 rounded-lg bg-[#1A1A1A] text-[#FAF8F5] text-xs font-medium hover:bg-[#2E2A26] transition cursor-pointer">
                        + Add Item
                    </button> --}}
                    <button type="button" id="add-item-btn"
                        style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; flex-shrink: 0; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 14px; font-weight: 500; transition: transform 0.5s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.5s ease;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                        <span class="swipe-bg"
                            style="pointer-events: none; position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                        <span style="pointer-events: none; position: relative; z-index: 1;">+ Add Item</span>
                    </button>
                </div>

                @error('items')
                    <p class="text-xs text-red-700">{{ $message }}</p>
                @enderror

                @php
                    $existingItems = $invoice->items->map(fn ($item) => [
                        'description' => $item->description,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                    ])->toArray();

                    $editItems = old('items', !empty($existingItems) ? $existingItems : [
                        ['description' => '', 'quantity' => 1, 'unit_price' => '0.00'],
                    ]);
                @endphp

                <div id="items-container" class="space-y-3">
                    @foreach($editItems as $index => $item)
                        <div class="grid grid-cols-12 gap-3 item-row items-center">
                            <input type="text" name="items[{{ $index }}][description]"
                                value="{{ $item['description'] ?? '' }}"
                                placeholder="Service or item description" required
                                class="col-span-5 rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                            <input type="number" name="items[{{ $index }}][quantity]"
                                value="{{ $item['quantity'] ?? 1 }}"
                                min="0.01" step="0.01" required
                                class="col-span-2 rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none qty-input">
                            <input type="number" name="items[{{ $index }}][unit_price]"
                                value="{{ $item['unit_price'] ?? '0.00' }}"
                                min="0" step="0.01" required
                                class="col-span-2 rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none price-input">
                            <button type="button" class="col-span-3 remove-row-btn"
                                    style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; justify-content: center; align-items: center; flex-shrink: 0; gap: 6px; padding: 10px 12px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px; font-weight: 500; transition: transform 0.5s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.5s ease;"
                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                                <span class="swipe-bg"
                                    style="pointer-events: none; position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                                <span style="pointer-events: none; position: relative; z-index: 1; width: 100%; text-align: center;">Remove</span>
                            </button>
                        </div>
                    @endforeach
                </div>

                <div class="pt-2 flex items-center justify-end gap-6 text-sm">
                    <span class="text-[#5C554E]">Estimated Total:</span>
                    <span id="invoice-total" class="text-base font-semibold text-[#1A1A1A]">0.00</span>
                </div>
                </div>

                <div>
                    <label for="notes" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Internal Notes
                    </label>
                    <textarea id="notes" name="notes" rows="3"
                            class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">{{ old('notes', $invoice->notes) }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 flex items-center justify-between gap-3">
                    <a href="{{ route('invoices.show', $invoice) }}"
                        style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; text-decoration: none; transition: transform 0.25s ease, box-shadow 0.25s ease;"
                        onmouseenter="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                        onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                            <span class="swipe-bg"
                                style="position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                            <span style="position: relative; z-index: 1;">Cancel</span>
                    </a>

                    <button type="submit"
                            style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; flex-shrink: 0; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 14px; font-weight: 500; transition: transform 0.5s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.5s ease;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                        <span class="swipe-bg"
                            style="pointer-events: none; position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                        <span style="pointer-events: none; position: relative; z-index: 1;">Update Invoice</span>
                    </button>
                </div>
                </form>
                </div>

                <script>
                    (function () {
                        const container = document.getElementById('items-container');
                        const addBtn = document.getElementById('add-item-btn');
                        const totalEl = document.getElementById('invoice-total');
                        let rowIndex = container.querySelectorAll('.item-row').length;

                        function recalculate() {
                            let sum = 0;
                            container.querySelectorAll('.item-row').forEach(row => {
                                const qty = parseFloat(row.querySelector('.qty-input')?.value || 0);
                                const price = parseFloat(row.querySelector('.price-input')?.value || 0);
                                sum += qty * price;
                            });
                            totalEl.textContent = sum.toFixed(2);
                        }

                        addBtn.addEventListener('click', (e) => {
                            e.preventDefault();
                            const div = document.createElement('div');
                            div.className = 'grid grid-cols-12 gap-3 item-row items-center pt-5';
                            div.innerHTML = `
                                <input type="text" name="items[${rowIndex}][description]" placeholder="Service or item description" required
                                    class="col-span-5 rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                                <input type="number" name="items[${rowIndex}][quantity]" value="1" min="0.01" step="0.01" required
                                    class="col-span-2 rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none qty-input">
                                <input type="number" name="items[${rowIndex}][unit_price]" value="0.00" min="0" step="0.01" required
                                    class="col-span-2 rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none price-input">
                                <button type="button" class="col-span-3 remove-row-btn"
                                        style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; justify-content: center; align-items: center; flex-shrink: 0; gap: 6px; padding: 10px 12px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px; font-weight: 500; transition: transform 0.5s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.5s ease;"
                                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                                    <span class="swipe-bg"
                                        style="pointer-events: none; position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                                    <span style="pointer-events: none; position: relative; z-index: 1; width: 100%; text-align: center;">Remove</span>
                                </button>
                            `;
                            container.appendChild(div);
                            rowIndex++;
                        });

                        container.addEventListener('input', (e) => {
                            if (e.target.classList.contains('qty-input') || e.target.classList.contains('price-input')) {
                                recalculate();
                            }
                        });

                        container.addEventListener('click', (e) => {
                            const removeBtn = e.target.closest('.remove-row-btn');
                            if (removeBtn && container.querySelectorAll('.item-row').length > 1) {
                                removeBtn.closest('.item-row').remove();
                                recalculate();
                            }
                        });

                        recalculate();
                    })();
                </script>
                @endsection