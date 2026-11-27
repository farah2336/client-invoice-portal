@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Good afternoon, let’s make today productive.')
@section('page-subtitle', 'Client relationships, billing status, and recent invoices at a glance')

@push('styles')
<style>
    @keyframes kpiEnter {
        0% {
            opacity: 0;
            transform: translateY(14px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .kpi-stagger-card {
        opacity: 0;
        animation: kpiEnter 1.1s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .dash-card {
        background-color: #FCF9F3;
        border: 1px solid #DECDAE;
        box-shadow: 0 2px 10px -4px rgba(92, 63, 34, 0.08);
        transition: transform 0.25s ease, opacity 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease;
    }

    .dash-focus-group:hover .dash-card:not(:hover) {
        opacity: 0.58;
    }

    .dash-card:hover {
        opacity: 1;
        background-color: #FFFDF9;
        transform: translateY(-7px);
        border-color: #B68D5B;
        box-shadow: 0 16px 28px -12px rgba(79, 51, 24, 0.22);
    }

    @media (prefers-reduced-motion: reduce) {
        .kpi-stagger-card {
            opacity: 1;
            animation: none;
        }
        .dash-card {
            transition: none;
        }
    }
</style>
@endpush

@section('header-actions')
    <a href="{{ route('clients.create') }}"
       class="px-3.5 py-2 rounded-xl text-xs font-medium bg-[#FAF6EE] border border-[#DFD2BC] text-[#3B3026] hover:bg-[#EFE5D4] transition-colors">
        + Add Client
    </a>
    <a href="{{ route('invoices.create') }}"
       class="px-4 py-2 rounded-xl text-xs font-semibold bg-[#7C522B] text-[#FAF6EE] hover:bg-[#664221] transition-colors">
        + New Invoice
    </a>
@endsection

@section('content')
    <div class="dash-focus-group space-y-6">

        <!-- Top KPI Summary Strip -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            <a href="{{ route('clients.index') }}" style="animation-delay: 120ms;"
            class="dash-card kpi-stagger-card rounded-2xl p-5 block">
                <div class="h-1 w-8 rounded-full bg-[#8B5E34]/55 mb-3"></div>
                <p class="text-3xl font-serif font-semibold text-[#231D17] tabular-nums">{{ $totalClients }}</p>
                <p class="text-[11px] font-semibold uppercase tracking-[0.13em] text-[#6E5944] mt-2">Clients</p>
                <p class="text-xs text-[#8A755E] mt-1">Active accounts</p>
            </a>

            <a href="{{ route('invoices.index') }}" style="animation-delay: 260ms;"
            class="dash-card kpi-stagger-card rounded-2xl p-5 block">
                <div class="h-1 w-8 rounded-full bg-[#9E6B3B]/55 mb-3"></div>
                <p class="text-3xl font-serif font-semibold text-[#231D17] tabular-nums">{{ $totalInvoices }}</p>
                <p class="text-[11px] font-semibold uppercase tracking-[0.13em] text-[#6E5944] mt-2">Invoices</p>
                <p class="text-xs text-[#8A755E] mt-1">All issued bills</p>
            </a>

            <a href="{{ route('invoices.index') }}" style="animation-delay: 400ms;"
            class="dash-card kpi-stagger-card rounded-2xl p-5 block">
                <div class="h-1 w-8 rounded-full bg-[#3F6B4D]/65 mb-3"></div>
                <p class="text-3xl font-serif font-semibold text-[#231D17] tabular-nums">{{ $paidInvoicesCount }}</p>
                <p class="text-[11px] font-semibold uppercase tracking-[0.13em] text-[#6E5944] mt-2">Paid</p>
                <p class="text-xs text-[#3F6B4D] mt-1">Settled invoices</p>
            </a>

            <a href="{{ route('invoices.index') }}" style="animation-delay: 540ms;"
            class="dash-card kpi-stagger-card rounded-2xl p-5 block">
                <div class="h-1 w-8 rounded-full bg-[#B5834B]/65 mb-3"></div>
                <p class="text-3xl font-serif font-semibold text-[#231D17] tabular-nums">{{ $unpaidInvoicesCount }}</p>
                <p class="text-[11px] font-semibold uppercase tracking-[0.13em] text-[#6E5944] mt-2">Open</p>
                <p class="text-xs text-[#8A755E] mt-1">Awaiting payment</p>
            </a>

            <a href="{{ route('invoices.index') }}" style="animation-delay: 680ms;"
            class="dash-card kpi-stagger-card col-span-2 sm:col-span-1 rounded-2xl p-5 block">
                <div class="h-1 w-8 rounded-full bg-[#A63B3B]/65 mb-3"></div>
                <p class="text-3xl font-serif font-semibold text-[#231D17] tabular-nums">{{ $overdueInvoicesCount }}</p>
                <p class="text-[11px] font-semibold uppercase tracking-[0.13em] text-[#6E5944] mt-2">Overdue</p>
                <p class="text-xs text-[#A63B3B] mt-1">Needs follow-up</p>
            </a>
        </div>

        <!-- Middle Section -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">

            <!-- Recent Invoices -->
            <div class="dash-card lg:col-span-7 bg-[#FAF6EE] border border-[#E4D7C3] rounded-2xl p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.14em] text-[#6E5C4A]">
                            Recent Invoices
                        </h2>
                        <a href="{{ route('invoices.index') }}" class="text-xs font-medium text-[#7C522B] hover:underline">
                            View all &rarr;
                        </a>
                    </div>

                    @if ($recentInvoices->isEmpty())
                        <div class="py-10 text-center">
                            <p class="text-sm font-medium text-[#4E4134]">No invoices created yet</p>
                            <p class="text-xs text-[#85715C] mt-1">Start by adding a client and creating your first invoice.</p>
                            <a href="{{ route('invoices.create') }}"
                               class="inline-block mt-4 px-4 py-2 rounded-xl text-xs font-semibold bg-[#E4D4BA] text-[#2B241E] hover:bg-[#D8C3A1] transition-colors">
                                Create Invoice
                            </a>
                        </div>
                    @else
                        <div class="divide-y divide-[#EFE6D6]">
                            @foreach ($recentInvoices as $invoice)
                                @php
                                    $rowAmount = $amountColumn ? ($invoice->{$amountColumn} ?? 0) : 0;
                                    $status = strtolower($invoice->status ?? 'draft');
                                    $badgeClasses = match ($status) {
                                        'paid' => 'bg-[#E3EFE6] text-[#2C5A3A]',
                                        'sent', 'pending', 'unpaid' => 'bg-[#E9EEF5] text-[#35557A]',
                                        'overdue' => 'bg-[#F8E6E5] text-[#943535]',
                                        default => 'bg-[#EFE8DA] text-[#6E5C4A]',
                                    };
                                @endphp
                                <a href="{{ route('invoices.show', $invoice) }}"
                                   class="py-3.5 flex items-center justify-between gap-3 hover:bg-[#F5EFE3]/60 -mx-2 px-2 rounded-xl transition-colors">
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-[#2B241E] truncate">
                                            {{ optional($invoice->client)->name ?? 'Client #' . ($invoice->client_id ?? '—') }}
                                        </p>
                                        <p class="text-xs text-[#85715C] mt-0.5">
                                            {{ $invoice->invoice_number ?? ('INV-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT)) }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-3 shrink-0">
                                        <span class="text-sm font-semibold text-[#2B241E] tabular-nums">
                                            {{ number_format((float) $rowAmount, 2) }}
                                        </span>
                                        @if ($hasStatus)
                                            <span class="px-2.5 py-1 rounded-md text-[11px] font-medium capitalize {{ $badgeClasses }}">
                                                {{ $invoice->status }}
                                            </span>
                                        @endif
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Billing Summary & Recent Clients -->
            <div class="lg:col-span-5 space-y-5">

                <!-- Billing Summary -->
                <div class="dash-card bg-[#FAF6EE] border border-[#E4D7C3] rounded-2xl p-6">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.14em] text-[#6E5C4A] mb-4">
                        Billing Summary
                    </h2>

                    <div class="grid grid-cols-2 gap-4 items-end">
                        <div>
                            <p class="text-xs text-[#85715C]">Total Billed</p>
                            <p class="text-2xl font-semibold text-[#2B241E] tabular-nums mt-1">
                                {{ number_format($totalRevenue, 2) }}
                            </p>
                        </div>

                        <div class="space-y-2.5 border-l border-[#EFE6D6] pl-4">
                            <div>
                                <p class="text-[11px] text-[#85715C]">Paid</p>
                                <p class="text-sm font-semibold text-[#2C5A3A] tabular-nums">
                                    {{ number_format($paidAmount, 2) }}
                                </p>
                            </div>
                            <div>
                                <p class="text-[11px] text-[#85715C]">Outstanding</p>
                                <p class="text-sm font-semibold text-[#7C522B] tabular-nums">
                                    {{ number_format($outstandingAmount, 2) }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Clients -->
                <div class="dash-card bg-[#FAF6EE] border border-[#E4D7C3] rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xs font-semibold uppercase tracking-[0.14em] text-[#6E5C4A]">
                            Recent Clients
                        </h2>
                        <a href="{{ route('clients.index') }}" class="text-xs font-medium text-[#7C522B] hover:underline">
                            View all &rarr;
                        </a>
                    </div>

                    @if ($recentClients->isEmpty())
                        <p class="text-xs text-[#85715C] py-4 text-center">
                            No clients added yet. <a href="{{ route('clients.create') }}" class="text-[#7C522B] font-medium underline">Add first client</a>.
                        </p>
                    @else
                        <div class="divide-y divide-[#EFE6D6]">
                            @foreach ($recentClients as $client)
                                <div class="py-2.5 flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-[#2B241E] truncate">{{ $client->name }}</p>
                                        <p class="text-xs text-[#85715C] truncate">{{ $client->email ?? $client->company ?? 'Client record' }}</p>
                                    </div>
                                    <a href="{{ route('clients.edit', $client) }}"
                                       class="text-xs font-medium text-[#7C522B] hover:underline shrink-0">
                                        Edit
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>

    </div>
@endsection