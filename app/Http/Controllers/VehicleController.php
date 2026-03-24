<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Staff;
use App\Models\Event;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $vehicles = Vehicle::with('staff')
            ->when($request->search, fn($q) =>
                $q->where('license_plate',    'like', "%{$request->search}%")
                ->orWhere('brand',          'like', "%{$request->search}%")
                ->orWhere('model',          'like', "%{$request->search}%")
                ->orWhere('registered_owner','like', "%{$request->search}%")
            )
            ->when($request->status,       fn($q) => $q->where('status', $request->status))
            ->when($request->vehicle_type, fn($q) => $q->where('vehicle_type', $request->vehicle_type))
            ->orderBy('license_plate')
            ->paginate(15)
            ->withQueryString();

        return view('vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $staffs = Staff::where('status', 'Active')->orderBy('first_name')->get();
        return view('vehicles.create', compact('staffs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id'             => 'nullable|exists:staff,id',
            'registered_owner'     => 'nullable|string|max:255',
            'license_plate'        => 'required|string|max:20|unique:vehicles,license_plate',
            'brand'                => 'required|string|max:100',
            'model'                => 'required|string|max:100',
            'vehicle_type'         => 'required|in:Car,Motorcycle',
            'manufacture_year'     => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'color'                => 'nullable|string|max:50',
            'vin'                  => 'nullable|string|max:100',
            'engine_number'        => 'nullable|string|max:100',
            'tax_expiry_date'      => 'nullable|date',
            'insurance_name'       => 'nullable|string|max:100',
            'insurance_expiry_date'=> 'nullable|date',
            'status'               => 'required|in:Available,Assigned,Maintenance,Disposed',
            'notes'                => 'nullable|string',
        ]);

        if (!empty($validated['staff_id'])) {
            $validated['status'] = 'Assigned';
        }

        $vehicle = Vehicle::create($validated);

        // Auto-create events for document expiry dates
        $this->syncVehicleEvents($vehicle, $validated);

        return redirect()->route('vehicles.index')
                        ->with('success', 'Vehicle added successfully.');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load('staff');
        return view('vehicles.show', compact('vehicle'));
    }

    public function edit(Vehicle $vehicle)
    {
        $staffs = Staff::where('status', 'Active')->orderBy('first_name')->get();
        return view('vehicles.edit', compact('vehicle', 'staffs'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'staff_id'             => 'nullable|exists:staff,id',
            'registered_owner'     => 'nullable|string|max:255',
            'license_plate'        => "required|string|max:20|unique:vehicles,license_plate,{$vehicle->id}",
            'brand'                => 'required|string|max:100',
            'model'                => 'required|string|max:100',
            'vehicle_type'         => 'required|in:Car,Motorcycle',
            'manufacture_year'     => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'color'                => 'nullable|string|max:50',
            'vin'                  => 'nullable|string|max:100',
            'engine_number'        => 'nullable|string|max:100',
            'tax_expiry_date'      => 'nullable|date',
            'insurance_name'       => 'nullable|string|max:100',
            'insurance_expiry_date'=> 'nullable|date',
            'status'               => 'required|in:Available,Assigned,Maintenance,Disposed',
            'notes'                => 'nullable|string',
        ]);

        $vehicle->update($validated);

        // Auto-create events for document expiry dates
        $this->syncVehicleEvents($vehicle, $validated);

        return redirect()->route('vehicles.index')
                        ->with('success', 'Vehicle updated successfully.');
    }

    // ── Private helper ────────────────────────────────────────
    private function syncVehicleEvents(Vehicle $vehicle, array $data): void
    {
        $label    = "{$vehicle->brand} {$vehicle->model} ({$vehicle->license_plate})";
        $userId   = auth()->id();

        $entries = [
            'tax_expiry_date'       => "Tax (STNK) Expiry — {$label}",
            'insurance_expiry_date' => "Insurance Expiry — {$label}",
        ];

        foreach ($entries as $field => $title) {
            if (empty($data[$field])) continue;

            // Update existing event if it already exists for this vehicle + type,
            // otherwise create a new one
            Event::updateOrCreate(
                [
                    // Match on title prefix so we don't duplicate on update
                    'title'   => $title,
                    'user_id' => $userId,
                ],
                [
                    'date'        => $data[$field],
                    'description' => "Auto-generated reminder for {$label}.",
                    'user_id'     => $userId,
                ]
            );
        }
    }
}