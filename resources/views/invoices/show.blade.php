@extends('layouts.app')

@section('page-title', 'Invoice ' . $invoice->invoice_number)
@section('page-subtitle', 'Invoice details, line items, and payment summary.')

@section('content')
    @php
        $badgeClasses = match($invoice->status) {
            'paid' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'sent' => 'bg-amber-100 text-amber-800 border-amber-200',
            'overdue' => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-[#EFEAE2] text-[#4A443E] border-[#D8CEBE]',
        };
    @endphp

    <div class="max-w-4xl space-y-6">
        {{-- Top Header & Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-semibold text-[#1A1A1A] tracking-tight">
                        {{ $invoice->invoice_number }}
                    </h1>
                    <span class="inline-block rounded-full border px-2.5 py-0.5 text-xs font-medium capitalize {{ $badgeClasses }}">
                        {{ $invoice->status }}
                    </span>
                </div>
                <p class="text-sm text-[#5C554E] mt-1">
                    Issued on {{ optional($invoice->issue_date)->format('M d, Y') ?? '—' }}
                    @if($invoice->due_date)
                        &middot; Due {{ $invoice->due_date->format('M d, Y') }}
                    @endif
                </p>
            </div>

            <div class="flex items-center gap-3">
                {{-- <a href="{{ route('invoices.index') }}"
                   class="px-4 py-2 rounded-lg border border-[#D8CEBE] text-sm font-medium text-[#1A1A1A] hover:bg-[#EFEAE2] transition">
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
                {{-- <button type="button" onclick="window.print()"
                        class="px-4 py-2 rounded-lg bg-[#8B5E34] text-[#FAF8F5] text-sm font-medium hover:bg-[#734C28] transition cursor-pointer">
                    Print
                </button> --}} 
                <button type="button" onclick="window.print()"
                        style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; flex-shrink: 0; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 14px; font-weight: 500; transition: transform 0.5s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.5s ease;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                        <span class="swipe-bg"
                            style="pointer-events: none; position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                        <span style="pointer-events: none; position: relative; z-index: 1;">Print</span>
                    </button>
                <a href="{{ route('invoices.pdf', $invoice) }}"
                    style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; text-decoration: none; transition: transform 0.25s ease, box-shadow 0.25s ease;"
                    onmouseenter="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                    onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                        <span class="swipe-bg"
                            style="position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                        <span style="position: relative; z-index: 1;">Save PDF</span>
                </a>
            </div>
        </div>

        {{-- Invoice Card --}}
        <div class="rounded-xl border border-[#E5DEC9] bg-[#FAF8F5] p-6 space-y-6 shadow-xs">
            {{-- Client & Dates Info --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 border-b border-[#EAE2D3] pb-6">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-[#5C554E] mb-1.5">Billed To</p>
                    <p class="text-base font-semibold text-[#1A1A1A]">{{ $invoice->client->name ?? '—' }}</p>
                    @if(!empty($invoice->client?->company))
                        <p class="text-sm text-[#5C554E]">{{ $invoice->client->company }}</p>
                    @endif
                    @if(!empty($invoice->client?->email))
                        <p class="text-sm text-[#5C554E]">{{ $invoice->client->email }}</p>
                    @endif
                    @if(!empty($invoice->client?->phone))
                        <p class="text-sm text-[#5C554E]">{{ $invoice->client->phone }}</p>
                    @endif
                    @if(!empty($invoice->client?->address))
                        <p class="text-sm text-[#5C554E] mt-1">{{ $invoice->client->address }}</p>
                    @endif
                </div>

                <div class="sm:text-right space-y-1.5 text-sm">
                    <p class="text-xs font-medium uppercase tracking-wider text-[#5C554E] mb-1.5">Invoice Summary</p>
                    <p class="text-[#5C554E]">
                        Invoice Number: <span class="font-medium text-[#1A1A1A]">{{ $invoice->invoice_number }}</span>
                    </p>
                    <p class="text-[#5C554E]">
                        Issue Date: <span class="font-medium text-[#1A1A1A]">{{ optional($invoice->issue_date)->format('M d, Y') ?? '—' }}</span>
                    </p>
                    <p class="text-[#5C554E]">
                        Due Date: <span class="font-medium text-[#1A1A1A]">{{ optional($invoice->due_date)->format('M d, Y') ?? '—' }}</span>
                    </p>
                </div>
            </div>

            {{-- Line Items Table --}}
            <div class="overflow-x-auto">
                <table class="w-full text-sm" style="width: 100%; border-collapse: separate; border-spacing: 0;">
                    <thead>
                        <tr style="background-color: #1F2421; color: #FAF8F5;">
                            <th class="py-3 px-4 font-medium"
                                style="background-color: #1F2421; color: #FAF8F5; text-align: left; border-top-left-radius: 8px; border-bottom-left-radius: 8px;">
                                Description
                            </th>
                            <th class="py-3 px-4 font-medium"
                                style="background-color: #1F2421; color: #FAF8F5; text-align: right;">
                                Qty
                            </th>
                            <th class="py-3 px-4 font-medium"
                                style="background-color: #1F2421; color: #FAF8F5; text-align: right;">
                                Unit Price
                            </th>
                            <th class="py-3 px-4 font-medium"
                                style="background-color: #1F2421; color: #FAF8F5; text-align: right; border-top-right-radius: 8px; border-bottom-right-radius: 8px;">
                                Line Total
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAE2D3]">
                        @forelse($invoice->items as $item)
                            <tr>
                                <td class="py-3 px-4 text-[#1A1A1A]" style="text-align: left;">{{ $item->description }}</td>
                                <td class="py-3 px-4 text-[#5C554E]" style="text-align: right;">{{ number_format($item->quantity, 2) }}</td>
                                <td class="py-3 px-4 text-[#5C554E]" style="text-align: right;">{{ number_format($item->unit_price, 2) }}</td>
                                <td class="py-3 px-4 font-medium text-[#1A1A1A]" style="text-align: right;">{{ number_format($item->line_total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 px-4 text-center text-[#5C554E]">
                                    No line items found for this invoice.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Totals & Notes --}}
            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-6 pt-2">
                <div class="sm:max-w-md">
                    @if(!empty($invoice->notes))
                        <p class="text-xs font-medium uppercase tracking-wider text-[#5C554E] mb-1">Notes</p>
                        <p class="text-sm text-[#5C554E] whitespace-pre-line">{{ $invoice->notes }}</p>
                    @endif
                </div>

                <div class="w-full sm:w-72 rounded-lg bg-[#F2ECE1] p-4 space-y-2 text-sm">
                    <div class="flex justify-between text-[#5C554E]">
                        <span>Subtotal</span>
                        <span>{{ number_format($invoice->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-[#5C554E]">
                        <span>Tax</span>
                        <span>{{ number_format($invoice->tax_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between border-t border-[#D8CEBE] pt-2 font-semibold text-[#1A1A1A] text-base">
                        <span>Total</span>
                        <span>{{ number_format($invoice->total_amount, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection