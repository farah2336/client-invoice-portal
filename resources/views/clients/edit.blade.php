@extends('layouts.app')

@section('page-title', 'Edit Client')
@section('page-subtitle', 'Update client profile details for ' . $client->name . '.')

@section('content')
    <div class="max-w-7xl">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-[#1A1A1A] tracking-tight">Edit Client</h1>
                <p class="text-sm text-[#5C554E] mt-1">Modify contact details or account status.</p>
            </div>
            {{-- <a href="{{ route('clients.index') }}" class="text-sm font-medium text-[#8B5E34] hover:underline">
                &larr; Back to Clients
            </a> --}}
            <a href="{{ route('clients.index') }}"
                    style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; text-decoration: none; transition: transform 0.25s ease, box-shadow 0.25s ease;"
                    onmouseenter="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                    onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                        <span class="swipe-bg"
                            style="position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                        <span style="position: relative; z-index: 1;">&larr;  Back to Clients</span>
            </a>
        </div>

        <form action="{{ route('clients.update', $client) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Client Name <span class="text-[#8B5E34]">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $client->name) }}" required
                           class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                    @error('name')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="company" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Company / Brand
                    </label>
                    <input type="text" id="company" name="company" value="{{ old('company', $client->company) }}"
                           class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                    @error('company')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="email" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Email Address <span class="text-[#8B5E34]">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email', $client->email) }}" required
                           class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                    @error('email')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Phone Number
                    </label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $client->phone) }}"
                           class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                    @error('phone')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="status" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Status
                    </label>
                    <select id="status" name="status"
                            class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                        <option value="active" {{ old('status', $client->status) === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $client->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="address" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Billing Address
                    </label>
                    <input type="text" id="address" name="address" value="{{ old('address', $client->address) }}"
                           class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                    @error('address')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                    Internal Notes
                </label>
                <textarea id="notes" name="notes" rows="3"
                          class="w-full rounded-lg border border-[#D8CEBE] bg-[#FAF8F5] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">{{ old('notes', $client->notes) }}</textarea>
                @error('notes')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

            {{-- <div class="pt-3 flex items-center justify-end gap-3">
                <a href="{{ route('clients.index') }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium text-[#5C554E] hover:text-[#1A1A1A] transition">
                    Cancel
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-[#1A1A1A] text-[#FAF8F5] text-sm font-medium hover:bg-[#2E2A26] transition cursor-pointer">
                    Update Client
                </button>
            </div> --}}
            <div class="pt-3 flex items-center justify-between gap-3 border-[#EAE2D3]">
                <a href="{{ route('clients.index') }}"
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
                    <span style="pointer-events: none; position: relative; z-index: 1;">Update Client</span>
                </button>
            </div>
        </form>
    </div>
@endsection