@extends('layouts.app')

@section('title', 'Clients')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    {{-- Page Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#E2D7C3] pb-4">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-[#8B5E34]">Client Directory</p>
            <h1 class="mt-1 font-serif text-2xl sm:text-3xl font-semibold text-[#1A1A1A]">Clients</h1>
        </div>

        {{-- + Add Client --}}
        <a href="{{ route('clients.create') }}"
            style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; text-decoration: none; transition: transform 0.25s ease, box-shadow 0.25s ease;"
            onmouseenter="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
            onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                <span class="swipe-bg"
                    style="position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                <span style="position: relative; z-index: 1;">+ Add Client</span>
        </a>
    </div>

    {{-- Flash Alerts --}}
    @if (session('success'))
        <div class="rounded-lg border border-[#C9D8C5] bg-[#F1F6EF] px-4 py-3 text-sm text-[#2F4F2F]">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-[#E2C2BC] bg-[#FAF0EE] px-4 py-3 text-sm text-[#7A2E22]">
            {{ session('error') }}
        </div>
    @endif

    {{-- Full-Width Search Bar Aligned With Table Right Edge --}}
    <form method="GET" action="{{ route('clients.index') }}" class="flex w-full items-center gap-3" style="margin-bottom: 24px;">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Search by client name, company, or email..."
               class="flex-1 rounded-lg border border-[#DDD3C3] bg-[#FCF9F3] px-4 py-2.5 text-sm text-[#1A1A1A] placeholder-[#9A8F80] transition focus:border-[#8B5E34] focus:outline-none">

        {{-- Search Button --}}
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

        @if(request()->filled('search'))
            <a href="{{ route('clients.index') }}"
               class="shrink-0 rounded-lg border border-[#D6C9B4] bg-[#FCF9F3] px-4 py-2.5 text-sm text-[#5C5346] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#EFE7D8]">
                Reset
            </a>
        @endif
    </form>

    {{-- Clients Table Card --}}
    <div class="overflow-x-auto rounded-xl border border-[#E6DEC8] bg-[#FCF9F3] shadow-sm" style="margin-top: 44px;">
        <table class="w-full min-w-[700px] border-collapse text-left text-sm">
            <thead>
               <tr class="bg-[#1F2421] text-xs font-semibold uppercase tracking-wider text-[#FAF8F5]"
                    style="background-color: #1F2421; color: #FAF8F5;">        
                    <th class="px-6 py-3.5 text-left" style="text-align: left;">Client / Company</th>
                    <th class="px-6 py-3.5 text-left" style="text-align: left;">Contact</th>
                    <th class="px-6 py-3.5 text-left" style="text-align: left;">Invoices</th>
                    <th class="px-6 py-3.5 text-center" style="text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#EDE6D6]">
                @forelse ($clients as $client)
                    <tr class="transition hover:bg-[#FAF6EE]/70">
                        <td class="px-6 py-3.5 align-middle" style="text-align: left;">
                            <div class="font-medium text-[#1A1A1A]">{{ $client->name }}</div>
                            @if($client->company)
                                <div class="text-xs text-[#6E6353]">{{ $client->company }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 align-middle text-[#5C5346]" style="text-align: left;">
                            <div>{{ $client->email ?? '—' }}</div>
                            @if($client->phone)
                                <div class="text-xs text-[#7D7262]">{{ $client->phone }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-3.5 align-middle" style="text-align: left;">
                            <span class="inline-block rounded-md bg-[#EFE7D8] px-2.5 py-1 text-xs font-medium text-[#5C5346]">
                                {{ $client->invoices_count }} {{ Str::plural('invoice', $client->invoices_count) }}
                            </span>
                        </td>
                        {{-- <td class="px-6 py-3.5 align-middle text-right whitespace-nowrap" style="text-align: right;">
                            <a href="{{ route('clients.edit', $client) }}"
                               class="mr-3 font-medium text-[#8B5E34] transition hover:text-[#764E29]">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('clients.destroy', $client) }}" class="inline"
                                  onsubmit="return confirm('Delete {{ addslashes($client->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-[#8C4A3E] transition hover:text-[#6B3329]">
                                    Delete
                                </button>
                            </form>
                        </td> --}}
                        <td class="px-6 py-3.5 align-middle text-right whitespace-nowrap" style="text-align: right;">
                            <div style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                {{-- Edit Button (Charcoal -> Warm Bronze Swipe) --}}
                                <a href="{{ route('clients.edit', $client) }}"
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

                                {{-- Delete Button (Warm Espresso -> Deep Burgundy Swipe) --}}
                                <form method="POST" action="{{ route('clients.destroy', $client) }}" style="display: inline; margin: 0;"
                                    onsubmit="return confirm('Delete {{ addslashes($client->name) }}?');">
                                    @csrf
                                    @method('DELETE')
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
                        <td colspan="4" class="px-8 py-14 text-center">
                            <div class="mx-auto flex max-w-md flex-col items-center space-y-4 px-4 py-5">
                                <p class="px-3 py-0 font-serif text-lg text-[#1A1A1A]">No clients found</p>
                                <p class="px-4 pt-2 pb-3 text-xs leading-relaxed text-[#6E6353]">Add your first client to begin issuing invoices.</p>
                                {{-- + New Client --}}
                                <a href="{{ route('clients.create') }}"
                                style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px; font-size: 12px; font-weight: 500; text-decoration: none; transition: transform 0.25s ease, box-shadow 0.25s ease;"
                                onmouseenter="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                                onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                                    <span class="swipe-bg"
                                        style="position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                                    <span style="position: relative; z-index: 1;">+ New Client</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($clients->hasPages())
        <div>
            {{ $clients->links() }}
        </div>
    @endif
</div>
@endsection