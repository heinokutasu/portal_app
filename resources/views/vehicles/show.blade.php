@extends('layouts.app')

@section('page-title', $vehicle->license_plate)

@section('content')
<div class="px-6 sm:px-10 lg:px-14 pt-0 md:pt-10 pb-10">
    <div class="max-w-3xl mx-auto space-y-10">

        {{-- ── Page Header ── --}}
        <div class="page-header hidden md:block">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('vehicles.index') }}" class="section-label hover:text-black transition-colors">Vehicles</a>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="section-label text-gray-600 font-mono">{{ $vehicle->license_plate }}</span>
            </div>
            <div class="flex items-end justify-between gap-4 flex-wrap">
                <div>
                    <h1 class="font-serif-header text-2xl md:text-3xl leading-tight">
                        {{ $vehicle->brand }} {{ $vehicle->model }}
                    </h1>
                    <p class="text-sm text-gray-400 mt-1">
                        {{ $vehicle->manufacture_year }} · {{ $vehicle->color ?? '' }} · {{ $vehicle->vehicle_type }}
                    </p>
                </div>
                <a href="{{ route('vehicles.edit', $vehicle) }}"
                   class="reveal reveal-1 flex items-center gap-2 bg-gray-900 hover:bg-black text-white
                          text-xs font-semibold px-5 py-3 rounded-xl transition-colors whitespace-nowrap
                          active:scale-95 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Edit Vehicle
                </a>
            </div>
        </div>

        {{-- ── Mobile header ── --}}
        <div class="flex items-center justify-between md:hidden pt-2">
            <div class="flex items-center gap-2 min-w-0">
                <a href="{{ route('vehicles.index') }}" class="section-label hover:text-black transition-colors shrink-0">Vehicles</a>
                <svg class="w-3 h-3 text-gray-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="section-label font-mono text-gray-600 truncate">{{ $vehicle->license_plate }}</span>
            </div>
            <a href="{{ route('vehicles.edit', $vehicle) }}"
               class="shrink-0 flex items-center gap-1.5 bg-gray-900 text-white text-xs font-semibold
                      px-4 py-2.5 rounded-xl transition-colors active:scale-95 ml-3">
                Edit
            </a>
        </div>

        {{-- ── Flash ── --}}
        @if (session('success'))
        <div class="reveal reveal-1 flex items-center gap-3 border border-green-100 bg-green-50 text-green-700 text-sm px-4 py-3 rounded-2xl">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        {{-- ── Status + expiry alerts ── --}}
        <div class="reveal reveal-1 flex flex-wrap items-center gap-3">
            @php
                $statusClass = match($vehicle->status) {
                    'Available'   => 'bg-green-50 text-green-700 border-green-100',
                    'Assigned'    => 'bg-blue-50 text-blue-600 border-blue-100',
                    'Maintenance' => 'bg-orange-50 text-orange-600 border-orange-100',
                    'Disposed'    => 'bg-gray-100 text-gray-400 border-gray-200',
                };
                $taxExpiring = $vehicle->tax_expiry_date && $vehicle->tax_expiry_date->lte(now()->addDays(30));
                $insExpiring = $vehicle->insurance_expiry_date && $vehicle->insurance_expiry_date->lte(now()->addDays(30));
                $taxExpired  = $vehicle->tax_expiry_date && $vehicle->tax_expiry_date->lt(now());
                $insExpired  = $vehicle->insurance_expiry_date && $vehicle->insurance_expiry_date->lt(now());
            @endphp

            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-semibold uppercase tracking-wide border {{ $statusClass }}">
                <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                {{ $vehicle->status }}
            </span>

            <span class="font-mono text-xs font-semibold bg-[#F4F4F4] text-gray-600 px-3 py-1.5 rounded-full tracking-wider">
                {{ $vehicle->license_plate }}
            </span>

            @if ($taxExpired)
            <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-600 border border-red-100">
                ⚠ Tax expired {{ $vehicle->tax_expiry_date->format('d M Y') }}
            </span>
            @elseif ($taxExpiring)
            <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[11px] font-semibold bg-orange-50 text-orange-600 border border-orange-100">
                Tax expires {{ $vehicle->tax_expiry_date->format('d M Y') }}
            </span>
            @endif

            @if ($insExpired)
            <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-600 border border-red-100">
                ⚠ Insurance expired {{ $vehicle->insurance_expiry_date->format('d M Y') }}
            </span>
            @elseif ($insExpiring)
            <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[11px] font-semibold bg-orange-50 text-orange-600 border border-orange-100">
                Insurance expires {{ $vehicle->insurance_expiry_date->format('d M Y') }}
            </span>
            @endif
        </div>

        {{-- ── Vehicle info card ── --}}
        <div class="reveal reveal-2 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 17H3a2 2 0 01-2-2V9a2 2 0 012-2h11l4 4 2 2v4h-2M7.5 17.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5zM17.5 17.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-800">Vehicle Details</p>
            </div>
            <div class="divide-y divide-[#EFEFEF]">
                @foreach ([
                    ['label' => 'Brand & Model', 'value' => $vehicle->brand . ' ' . $vehicle->model],
                    ['label' => 'Type',          'value' => $vehicle->vehicle_type],
                    ['label' => 'License Plate', 'value' => $vehicle->license_plate, 'mono' => true],
                    ['label' => 'Registered Owner',       'value' => $vehicle->registered_owner ?? '—'],
                    ['label' => 'Year',          'value' => $vehicle->manufacture_year ?? '—'],
                    ['label' => 'Color',         'value' => $vehicle->color ?? '—'],
                ] as $row)
                <div class="flex items-start gap-6 px-6 py-4">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400 w-32 shrink-0 pt-0.5">{{ $row['label'] }}</p>
                    @if (!empty($row['mono']))
                        <span class="font-mono text-sm font-semibold text-gray-700 bg-[#F4F4F4] px-2.5 py-0.5 rounded-lg tracking-wider">{{ $row['value'] }}</span>
                    @else
                        <p class="text-sm text-gray-700">{{ $row['value'] }}</p>
                    @endif
                </div>
                @endforeach

                {{-- Assigned staff --}}
                <div class="flex items-start gap-6 px-6 py-4">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400 w-32 shrink-0 pt-0.5">Assigned To</p>
                    @if ($vehicle->staff)
                        <a href="{{ route('staff.show', $vehicle->staff) }}"
                           class="text-sm text-gray-700 hover:text-black transition-colors underline underline-offset-2">
                            {{ $vehicle->staff->first_name }} {{ $vehicle->staff->last_name }}
                        </a>
                    @else
                        <p class="text-sm text-gray-400">Unassigned</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── Technical card ── --}}
        @if ($vehicle->vin || $vehicle->engine_number)
        <div class="reveal reveal-3 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-800">Technical Details</p>
            </div>
            <div class="divide-y divide-[#EFEFEF]">
                @foreach ([
                    ['label' => 'VIN / No. Rangka', 'value' => $vehicle->vin           ?? '—'],
                    ['label' => 'Engine Number',    'value' => $vehicle->engine_number  ?? '—'],
                ] as $row)
                <div class="flex items-start gap-6 px-6 py-4">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400 w-32 shrink-0 pt-0.5">{{ $row['label'] }}</p>
                    <span class="font-mono text-sm {{ $row['value'] === '—' ? 'text-gray-400' : 'text-gray-700 bg-[#F4F4F4] px-2.5 py-0.5 rounded-lg' }}">{{ $row['value'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ── Documents card ── --}}
        <div class="reveal reveal-4 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-800">Documents & Insurance</p>
            </div>
            <div class="divide-y divide-[#EFEFEF]">

                {{-- Tax expiry --}}
                <div class="flex items-start gap-6 px-6 py-4">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400 w-32 shrink-0 pt-0.5">Tax (STNK)</p>
                    @if ($vehicle->tax_expiry_date)
                        <span class="text-sm {{ $taxExpired ? 'text-red-600 font-semibold' : ($taxExpiring ? 'text-orange-600 font-semibold' : 'text-gray-700') }}">
                            {{ $vehicle->tax_expiry_date->format('d M Y') }}
                            @if ($taxExpired) <span class="text-xs font-normal">(expired)</span>
                            @elseif ($taxExpiring) <span class="text-xs font-normal">(expires soon)</span>
                            @endif
                        </span>
                    @else
                        <p class="text-sm text-gray-400">—</p>
                    @endif
                </div>

                {{-- Insurance --}}
                <div class="flex items-start gap-6 px-6 py-4">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400 w-32 shrink-0 pt-0.5">Insurance</p>
                    <div>
                        <p class="text-sm text-gray-700">{{ $vehicle->insurance_name ?? '—' }}</p>
                        @if ($vehicle->insurance_expiry_date)
                        <p class="text-xs mt-0.5 {{ $insExpired ? 'text-red-600 font-semibold' : ($insExpiring ? 'text-orange-600 font-semibold' : 'text-gray-400') }}">
                            Expires {{ $vehicle->insurance_expiry_date->format('d M Y') }}
                            @if ($insExpired) (expired)
                            @elseif ($insExpiring) (expires soon)
                            @endif
                        </p>
                        @endif
                    </div>
                </div>

                {{-- Notes --}}
                @if ($vehicle->notes)
                <div class="flex items-start gap-6 px-6 py-4">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400 w-32 shrink-0 pt-0.5">Notes</p>
                    <p class="text-sm text-gray-600 leading-relaxed">{{ $vehicle->notes }}</p>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection