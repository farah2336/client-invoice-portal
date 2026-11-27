@extends('layouts.app')

@section('page-title', 'Invoices')
@section('page-subtitle', 'Track billing status, due dates, and client payments.')

@section('content')
    <div class="max-w-6xl space-y-6">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#6A6258]">
                    Invoice Ledger
                </p>
                <h1 class="text-3xl font-serif font-semibold text-[#1B1A18] tracking-tight mt-0.5">
                    Invoices
                </h1>
            </div>

            {{-- <a href="{{ route('invoices.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#1B1A18] text-[#F6F2EA] text-sm font-medium hover:bg-[#2E2B27] transition shrink-0">
                <span>+ Create Invoice</span>
            </a> --}}
            <a href="{{ route('invoices.create') }}"
            style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; text-decoration: none; transition: transform 0.25s ease, box-shadow 0.25s ease;"
            onmouseenter="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
            onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                <span class="swipe-bg"
                    style="position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                <span style="position: relative; z-index: 1;">+ Create Invoice</span>
        </a>
        </div>

        {{-- Search Bar --}}
        <form action="{{ route('invoices.index') }}" method="GET" class="flex items-center gap-3">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by invoice number, client name, or status..."
                       class="w-full rounded-lg border border-[#D4CBB8] bg-[#EFECE4] px-4 py-2.5 text-sm text-[#1B1A18] placeholder-[#8C8378] focus:border-[#1B1A18] focus:outline-none">
            </div>

            {{-- <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-lg bg-[#1B1A18] text-[#F6F2EA] text-sm font-medium hover:bg-[#2E2B27] transition shrink-0 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <span>Search</span>
            </button> --}}
            <button type="submit"
                style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; flex-shrink: 0; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px; border: none; cursor: pointer; font-size: 14px; font-weight: 500; transition: transform 0.5s cubic-bezier(0.25, 0.8, 0.25, 1), box-shadow 0.5s ease;"
                onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                <span class="swipe-bg"
                    style="pointer-events: none; position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                <svg style="pointer-events: none; position: relative; z-index: 1; width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z" />
                </svg>
                <span style="pointer-events: none; position: relative; z-index: 1;">Search</span>
            </button>
        </form>

        @if(session('success'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- Table --}}
        <div class="overflow-x-auto rounded-xl border border-[#D4CBB8] bg-[#F6F2EA]">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-[#1F2421] text-xs font-semibold uppercase tracking-wider text-[#FAF8F5]"
                        style="background-color: #1F2421; color: #FAF8F5;">
                        <th class="py-4 px-6 text-left" style="text-align: left;" rounded-tl-xl">Invoice / Client</th>
                        <th class="py-4 text-left" style="text-align: left;" px-6">Dates &amp; Status</th>
                        <th class="py-4 text-left" style="text-align: left;" px-6">Total Amount</th>
                        <th class="py-4 px-6 text-center" style="text-align: center; rounded-tr-xl">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DFD7C8]">
                    @forelse($invoices as $invoice)
                        @php
                            $badgeClasses = match($invoice->status) {
                                'paid' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'sent' => 'bg-amber-100 text-amber-800 border-amber-200',
                                'overdue' => 'bg-rose-100 text-rose-800 border-rose-200',
                                default => 'bg-[#EAE4D7] text-[#4A443E] border-[#CFC5B4]',
                            };
                        @endphp
                        <tr class="hover:bg-[#EFECE4] transition">
                            <td class="py-4 px-6 align-top">
                                <div class="font-semibold text-[#1B1A18]">
                                    <a href="{{ route('invoices.show', $invoice) }}" class="hover:underline">
                                        {{ $invoice->invoice_number }}
                                    </a>
                                </div>
                                <div class="text-xs text-[#6A6258] mt-0.5">
                                    {{ $invoice->client->name ?? '—' }}
                                    @if(!empty($invoice->client?->company))
                                        &middot; {{ $invoice->client->company }}
                                    @endif
                                </div>
                            </td>

                            <td class="py-4 px-6 align-top text-xs text-[#6A6258] space-y-1">
                                <div>
                                    Issued: <span class="text-[#1B1A18] font-medium">{{ optional($invoice->issue_date)->format('M d, Y') ?? '—' }}</span>
                                    @if($invoice->due_date)
                                        &middot; Due: <span class="text-[#1B1A18] font-medium">{{ $invoice->due_date->format('M d, Y') }}</span>
                                    @endif
                                </div>
                                <div>
                                    <span class="inline-block rounded-full border px-2.5 py-0.5 text-[11px] font-medium capitalize {{ $badgeClasses }}">
                                        {{ $invoice->status }}
                                    </span>
                                </div>
                            </td>

                            <td class="py-4 px-6 align-top font-semibold text-[#1B1A18]">
                                {{ number_format($invoice->total_amount, 2) }}
                            </td>

                            <td class="py-4 px-6 align-top text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    {{-- <a href="{{ route('invoices.edit', $invoice) }}"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#1B1A18] text-xs font-medium text-[#F6F2EA] hover:bg-[#2E2B27] transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                        <span>Edit</span>
                                    </a> --}}
                                    <a href="{{ route('invoices.edit', $invoice) }}"
                                        style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; border-radius: 7px; font-size: 12.5px; font-weight: 500; text-decoration: none; transition: transform 0.25s ease, box-shadow 0.25s ease;"
                                        onmouseenter="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 5px 12px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                                        onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                                            <span class="swipe-bg"
                                                style="pointer-events: none; position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                                            <svg style="pointer-events: none; position: relative; z-index: 1; width: 13px; height: 13px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                            </svg>
                                            <span style="pointer-events: none; position: relative; z-index: 1;">Edit</span>
                                    </a>
                                    <form action="{{ route('invoices.destroy', $invoice) }}" method="POST"
                                          onsubmit="return confirm('Delete invoice {{ $invoice->invoice_number }}?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        {{-- <button type="submit"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#463327] text-xs font-medium text-[#F6F2EA] hover:bg-[#32231A] transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            <span>Delete</span>
                                        </button> --}}
                                        <button type="submit"
                                                style="background-color: #4A3B32; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; border-radius: 7px; border: none; cursor: pointer; font-size: 12.5px; font-weight: 500; transition: transform 0.25s ease, box-shadow 0.25s ease;"
                                                onmouseenter="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 5px 12px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                                                onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                                            <span class="swipe-bg"
                                                style="pointer-events: none; position: absolute; inset: 0; background-color: #7A2E26; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                                            <svg style="pointer-events: none; position: relative; z-index: 1; width: 13px; height: 13px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                            </svg>
                                            <span style="pointer-events: none; position: relative; z-index: 1;">Delete</span>
                                        </button>

                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 px-6 text-center text-sm text-[#6A6258]">
                                No invoices found. Click <strong>+ Create Invoice</strong> to issue your first one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($invoices->hasPages())
            <div class="pt-1">
                {{ $invoices->withQueryString()->links() }}
            </div>
        @endif
    </div>
@endsection