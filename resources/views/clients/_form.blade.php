<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Full Name --}}
    <div>
        <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-[#5C5346] mb-2">
            Client Name <span class="text-[#8B5E34]">*</span>
        </label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $client->name ?? '') }}" required
               placeholder="e.g. Ayesha Siddiqui"
               class="w-full rounded-lg border border-[#DDD3C3] bg-[#FAF6EE] px-4 py-2.5 text-sm text-[#1A1A1A] placeholder-[#9A8F80] focus:border-[#8B5E34] focus:bg-[#FCF9F3] focus:outline-none focus:ring-1 focus:ring-[#8B5E34] transition">
        @error('name')
            <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    {{-- Company --}}
    <div>
        <label for="company" class="block text-xs font-semibold uppercase tracking-wider text-[#5C5346] mb-2">
            Company
        </label>
        <input type="text" name="company" id="company"
               value="{{ old('company', $client->company ?? '') }}"
               placeholder="e.g. Crescent Studio"
               class="w-full rounded-lg border border-[#DDD3C3] bg-[#FAF6EE] px-4 py-2.5 text-sm text-[#1A1A1A] placeholder-[#9A8F80] focus:border-[#8B5E34] focus:bg-[#FCF9F3] focus:outline-none focus:ring-1 focus:ring-[#8B5E34] transition">
        @error('company')
            <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    {{-- Email --}}
    <div>
        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#5C5346] mb-2">
            Email Address
        </label>
        <input type="email" name="email" id="email"
               value="{{ old('email', $client->email ?? '') }}"
               placeholder="billing@company.com"
               class="w-full rounded-lg border border-[#DDD3C3] bg-[#FAF6EE] px-4 py-2.5 text-sm text-[#1A1A1A] placeholder-[#9A8F80] focus:border-[#8B5E34] focus:bg-[#FCF9F3] focus:outline-none focus:ring-1 focus:ring-[#8B5E34] transition">
        @error('email')
            <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    {{-- Phone --}}
    <div>
        <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-[#5C5346] mb-2">
            Phone Number
        </label>
        <input type="text" name="phone" id="phone"
               value="{{ old('phone', $client->phone ?? '') }}"
               placeholder="+92 300 0000000"
               class="w-full rounded-lg border border-[#DDD3C3] bg-[#FAF6EE] px-4 py-2.5 text-sm text-[#1A1A1A] placeholder-[#9A8F80] focus:border-[#8B5E34] focus:bg-[#FCF9F3] focus:outline-none focus:ring-1 focus:ring-[#8B5E34] transition">
        @error('phone')
            <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    {{-- Address --}}
    <div class="md:col-span-2">
        <label for="address" class="block text-xs font-semibold uppercase tracking-wider text-[#5C5346] mb-2">
            Address
        </label>
        <textarea name="address" id="address" rows="2"
                  placeholder="Street, city, postal code"
                  class="w-full rounded-lg border border-[#DDD3C3] bg-[#FAF6EE] px-4 py-2.5 text-sm text-[#1A1A1A] placeholder-[#9A8F80] focus:border-[#8B5E34] focus:bg-[#FCF9F3] focus:outline-none focus:ring-1 focus:ring-[#8B5E34] transition">{{ old('address', $client->address ?? '') }}</textarea>
        @error('address')
            <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>

    {{-- Notes --}}
    <div class="md:col-span-2">
        <label for="notes" class="block text-xs font-semibold uppercase tracking-wider text-[#5C5346] mb-2">
            Notes
        </label>
        <textarea name="notes" id="notes" rows="3"
                  placeholder="Payment terms or notes..."
                  class="w-full rounded-lg border border-[#DDD3C3] bg-[#FAF6EE] px-4 py-2.5 text-sm text-[#1A1A1A] placeholder-[#9A8F80] focus:border-[#8B5E34] focus:bg-[#FCF9F3] focus:outline-none focus:ring-1 focus:ring-[#8B5E34] transition">{{ old('notes', $client->notes ?? '') }}</textarea>
        @error('notes')
            <p class="mt-1.5 text-xs text-red-700">{{ $message }}</p>
        @enderror
    </div>
</div>

<div class="mt-8 pt-6 border-t border-[#E6DEC8] flex items-center justify-end gap-3">
    <a href="{{ route('clients.index') }}"
       class="rounded-lg border border-[#D6C9B4] bg-transparent px-4 py-2.5 text-sm font-medium text-[#5C5346] hover:bg-[#EFE7D8] transition">
        Cancel
    </a>
    <button type="submit"
            class="rounded-lg bg-[#8B5E34] px-5 py-2.5 text-sm font-medium text-[#FCF9F3] shadow-sm hover:bg-[#7C522B] transition">
        {{ $submitLabel }}
    </button>
</div>