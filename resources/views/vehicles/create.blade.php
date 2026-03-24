@extends('layouts.app')

@section('page-title', 'Add Vehicle')

@section('content')
<div class="px-6 sm:px-10 lg:px-14 pt-0 md:pt-10 pb-10">
    <div class="max-w-2xl mx-auto space-y-10">

        {{-- ── Page Header ── --}}
        <div class="page-header hidden md:block">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('vehicles.index') }}" class="section-label hover:text-black transition-colors">Vehicles</a>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="section-label text-gray-600">New Vehicle</span>
            </div>
            <h1 class="font-serif-header text-2xl md:text-3xl leading-tight">Add Vehicle</h1>
            <p class="text-sm text-gray-400 mt-3">Register a new vehicle to the fleet.</p>
        </div>

        {{-- ── Mobile header ── --}}
        <div class="flex items-center gap-2 md:hidden pt-2">
            <a href="{{ route('vehicles.index') }}" class="section-label hover:text-black transition-colors">Vehicles</a>
            <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="section-label text-gray-600">New</span>
        </div>

        {{-- ── Errors ── --}}
        @if ($errors->any())
        <div class="reveal reveal-1 flex items-start gap-3 border border-red-100 bg-red-50 text-red-600 text-sm px-4 py-3 rounded-2xl">
            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('vehicles.store') }}" method="POST">
            @csrf

            {{-- ── Basic Info ── --}}
            <div class="reveal reveal-1 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden mb-5">
                <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                    <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 17H3a2 2 0 01-2-2V9a2 2 0 012-2h11l4 4 2 2v4h-2M7.5 17.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM17.5 17.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-800">Vehicle Information</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Fields marked <span class="text-red-400">*</span> are required.</p>
                    </div>
                </div>

                <div class="px-6 py-6 space-y-5">

                    {{-- Company + Type --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                Type <span class="text-red-400">*</span>
                            </label>
                            <select name="vehicle_type" required
                                    class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all
                                           focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                           {{ $errors->has('vehicle_type') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                                <option value="">Select type…</option>
                                <option value="Car"        {{ old('vehicle_type') === 'Car'        ? 'selected' : '' }}>Car</option>
                                <option value="Motorcycle" {{ old('vehicle_type') === 'Motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                            </select>
                            @error('vehicle_type')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                Registered Owner
                            </label>
                            <input type="text" name="registered_owner"
                                value="{{ old('registered_owner', $vehicle->registered_owner ?? '') }}"
                                placeholder="e.g. PT Maju Bersama or Budi Santoso"
                                class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white
                                        transition-all placeholder:text-gray-300
                                        focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                            @error('registered_owner')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- Brand + Model --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                Brand <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="brand" value="{{ old('brand') }}" required
                                   placeholder="e.g. Toyota"
                                   class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                          {{ $errors->has('brand') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            @error('brand')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                Model <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="model" value="{{ old('model') }}" required
                                   placeholder="e.g. Avanza"
                                   class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                          {{ $errors->has('model') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            @error('model')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- License plate + Year --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                License Plate <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="license_plate" value="{{ old('license_plate') }}" required
                                   placeholder="e.g. B 1234 XYZ"
                                   class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all placeholder:text-gray-300
                                          font-mono tracking-wider uppercase
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                          {{ $errors->has('license_plate') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            @error('license_plate')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Year</label>
                            <input type="number" name="manufacture_year" value="{{ old('manufacture_year') }}"
                                   placeholder="{{ date('Y') }}" min="1900" max="{{ date('Y') + 1 }}"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                    </div>

                    {{-- Color --}}
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Color</label>
                        <input type="text" name="color" value="{{ old('color') }}"
                               placeholder="e.g. Silver"
                               class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                      focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                            Status <span class="text-red-400">*</span>
                        </label>
                        <select name="status" required id="status-select"
                                class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all
                                       focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                            @foreach (['Available','Assigned','Maintenance','Disposed'] as $s)
                            <option value="{{ $s }}" {{ old('status','Available') === $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Assigned staff --}}
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Assigned Staff</label>
                        <select name="staff_id" id="staff-select"
                                class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all
                                       focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                            <option value="">Unassigned</option>
                            @foreach ($staffs as $staff)
                            <option value="{{ $staff->id }}" {{ old('staff_id') == $staff->id ? 'selected' : '' }}>
                                {{ $staff->first_name }} {{ $staff->last_name }} — {{ $staff->company->name ?? '' }}
                            </option>
                            @endforeach
                        </select>
                        <p class="mt-1.5 text-xs text-gray-400">Selecting a staff member will automatically set status to Assigned.</p>
                    </div>

                </div>
            </div>

            {{-- ── Technical Details ── --}}
            <div class="reveal reveal-2 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden mb-5">
                <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                    <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-800">Technical Details</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Chassis, engine and identification numbers.</p>
                    </div>
                </div>

                <div class="px-6 py-6 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">VIN / No. Rangka</label>
                            <input type="text" name="vin" value="{{ old('vin') }}"
                                   placeholder="Chassis number"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                          font-mono focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Engine Number</label>
                            <input type="text" name="engine_number" value="{{ old('engine_number') }}"
                                   placeholder="No. Mesin"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                          font-mono focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Documents ── --}}
            <div class="reveal reveal-3 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden mb-5">
                <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                    <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-800">Documents & Insurance</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Tax (STNK) and insurance expiry dates.</p>
                    </div>
                </div>

                <div class="px-6 py-6 space-y-5">
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Tax Expiry Date (STNK)</label>
                        <input type="date" name="tax_expiry_date" value="{{ old('tax_expiry_date') }}"
                               class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all
                                      focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Insurance Provider</label>
                            <input type="text" name="insurance_name" value="{{ old('insurance_name') }}"
                                   placeholder="e.g. Garda Oto, Allianz"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Insurance Expiry</label>
                            <input type="date" name="insurance_expiry_date" value="{{ old('insurance_expiry_date') }}"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                    </div>

                    {{-- Notes --}}
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Notes</label>
                        <textarea name="notes" rows="3"
                                  placeholder="e.g. Scratched rear bumper, due for service…"
                                  class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all
                                         placeholder:text-gray-300 resize-none
                                         focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ── Footer ── --}}
            <div class="reveal reveal-4 flex items-center justify-between gap-3 px-6 py-5
                        bg-white border border-[#EFEFEF] rounded-2xl shadow-sm">
                <a href="{{ route('vehicles.index') }}"
                   class="text-xs font-semibold text-gray-400 hover:text-gray-700 transition-colors uppercase tracking-widest">
                    Cancel
                </a>
                <button type="submit"
                        class="flex items-center gap-2 bg-gray-900 hover:bg-black text-white
                               text-xs font-semibold px-6 py-3 rounded-xl transition-colors active:scale-95 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save Vehicle
                </button>
            </div>

        </form>
    </div>
</div>

@section('scripts')
// Auto-set status to Assigned when staff is selected
document.getElementById('staff-select').addEventListener('change', function () {
    const statusSelect = document.getElementById('status-select');
    if (this.value) {
        statusSelect.value = 'Assigned';
    } else if (statusSelect.value === 'Assigned') {
        statusSelect.value = 'Available';
    }
});
@endsection
@endsection