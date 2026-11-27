@extends('layouts.app')

@section('page-title', 'Add Client')
@section('page-subtitle', 'Create a new client record for projects and invoicing.')

@section('content')
    <div class="max-w-3xl">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-[#1A1A1A] tracking-tight">New Client</h1>
                <p class="text-sm text-[#5C554E] mt-1">Enter contact and company details below.</p>
            </div>
            <a href="{{ route('clients.index') }}"
                    style="background-color: #1F2421; color: #FFFFFF; position: relative; overflow: hidden; display: inline-flex; align-items: center; gap: 6px; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-weight: 500; text-decoration: none; transition: transform 0.25s ease, box-shadow 0.25s ease;"
                    onmouseenter="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 14px rgba(0,0,0,0.14)'; this.querySelector('.swipe-bg').style.transform='translateX(0%)';"
                    onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 2px rgba(0,0,0,0.06)'; this.querySelector('.swipe-bg').style.transform='translateX(100%)';">
                        <span class="swipe-bg"
                            style="position: absolute; inset: 0; background-color: #8B5E34; transform: translateX(100%); transition: transform 0.65s cubic-bezier(0.25, 0.8, 0.25, 1); z-index: 0;"></span>
                        <span style="position: relative; z-index: 1;">&larr;  Back to Clients</span>
            </a>
        </div>

        <form id="client-create-form" action="{{ route('clients.store') }}" method="POST" novalidate
              class="p-6 space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Client Name <span class="text-[#8B5E34]">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required data-required="true"
                           class="w-full rounded-lg border border-[#D8CEBE] bg-[#F7F4EF] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                    @error('name')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="company" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Company / Brand
                    </label>
                    <input type="text" id="company" name="company" value="{{ old('company') }}"
                           class="w-full rounded-lg border border-[#D8CEBE] bg-[#F7F4EF] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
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
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required data-required="true"
                           class="w-full rounded-lg border border-[#D8CEBE] bg-[#F7F4EF] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                    @error('email')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Phone Number
                    </label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                           class="w-full rounded-lg border border-[#D8CEBE] bg-[#F7F4EF] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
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
                            class="w-full rounded-lg border border-[#D8CEBE] bg-[#F7F4EF] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="address" class="block text-sm font-medium text-[#1A1A1A] mb-1.5">
                        Billing Address
                    </label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}"
                           class="w-full rounded-lg border border-[#D8CEBE] bg-[#F7F4EF] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">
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
                          class="w-full rounded-lg border border-[#D8CEBE] bg-[#F7F4EF] px-3.5 py-2 text-sm text-[#1A1A1A] focus:border-[#8B5E34] focus:outline-none">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="mt-1 text-xs text-red-700">{{ $message }}</p>
                @enderror
            </div>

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
                    <span style="pointer-events: none; position: relative; z-index: 1;">Save Client</span>
                </button>
            </div>
        </form>

        <script>
            (function () {
                const form = document.getElementById('client-create-form');
                if (!form) return;

                const requiredFields = Array.from(form.querySelectorAll('[data-required="true"]'));

                function setFieldError(input, message) {
                    input.classList.remove('border-[#D8CEBE]', 'border-[#8B5E34]');
                    input.classList.add('border-red-600', 'ring-1', 'ring-red-600/30');
                    input.style.borderColor = '#DC2626';

                    let errEl = input.parentElement.querySelector('.js-field-error');
                    if (!errEl) {
                        errEl = document.createElement('p');
                        errEl.className = 'js-field-error mt-1 text-xs text-red-700';
                        input.parentElement.appendChild(errEl);
                    }
                    errEl.textContent = message;
                }

                function clearFieldError(input) {
                    input.classList.remove('border-red-600', 'ring-1', 'ring-red-600/30');
                    input.classList.add('border-[#D8CEBE]');
                    input.style.borderColor = '';

                    const errEl = input.parentElement.querySelector('.js-field-error');
                    if (errEl) {
                        errEl.remove();
                    }
                }

                function highlightPreviousEmptyFields(currentInput) {
                    const currentIndex = requiredFields.indexOf(currentInput);
                    if (currentIndex <= 0) return;

                    for (let i = 0; i < currentIndex; i++) {
                        const prevField = requiredFields[i];
                        if (!prevField.value.trim()) {
                            setFieldError(prevField, 'Please fill this field first.');
                        }
                    }
                }

                requiredFields.forEach((field) => {
                    field.addEventListener('input', () => {
                        if (field.value.trim()) {
                            clearFieldError(field);
                            highlightPreviousEmptyFields(field);
                        }
                    });

                    field.addEventListener('focus', () => {
                        highlightPreviousEmptyFields(field);
                    });
                });

                form.addEventListener('submit', async (e) => {
                    e.preventDefault();

                    let firstInvalid = null;
                    let hasClientError = false;

                    requiredFields.forEach((field) => {
                        const val = field.value.trim();
                        if (!val) {
                            setFieldError(field, 'This field is required.');
                            hasClientError = true;
                            if (!firstInvalid) firstInvalid = field;
                        } else if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
                            setFieldError(field, 'Please enter a valid email address.');
                            hasClientError = true;
                            if (!firstInvalid) firstInvalid = field;
                        } else {
                            clearFieldError(field);
                        }
                    });

                    if (hasClientError) {
                        if (firstInvalid) firstInvalid.focus();
                        return;
                    }

                    try {
                        const formData = new FormData(form);
                        const response = await fetch(form.action, {
                            method: 'POST',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        if (response.status === 422) {
                            const data = await response.json();
                            Object.entries(data.errors || {}).forEach(([fieldName, messages]) => {
                                const input = form.querySelector(`[name="${fieldName}"]`);
                                if (input) setFieldError(input, messages[0]);
                            });
                            return;
                        }

                        if (response.ok) {
                            const data = await response.json().catch(() => ({}));
                            window.location.href = data.redirect || "{{ route('clients.index') }}";
                        }
                    } catch (err) {
                        form.submit();
                    }
                });
            })();
        </script>
    </div>
@endsection