<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    public function index()
    {
        $machines = Machine::withCount(['schedules as active_schedules_count' => function ($q) {
            $q->whereIn('status', ['scheduled', 'in_progress']);
        }])->latest()->paginate(15);
        return view('machines.index', compact('machines'));
    }

    public function create()
    {
        return view('machines.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'machine_code'      => 'required|string|max:50|unique:machines',
            'description'       => 'nullable|string',
            'capacity_per_hour' => 'required|numeric|min:1',
            'status'            => 'required|in:active,idle,maintenance,offline',
            'location'          => 'nullable|string|max:255',
        ]);

        Machine::create($request->all());
        return redirect()->route('machines.index')->with('success', 'Machine added successfully!');
    }

    public function show(Machine $machine)
    {
        $machine->load(['schedules.productionOrder.productSize.product']);
        $schedules = $machine->schedules()->with('productionOrder.productSize.product')->latest()->paginate(10);
        return view('machines.show', compact('machine', 'schedules'));
    }

    public function edit(Machine $machine)
    {
        return view('machines.edit', compact('machine'));
    }

    public function update(Request $request, Machine $machine)
    {
        $request->validate([
            'name'              => 'required|string|max:255',
            'machine_code'      => 'required|string|max:50|unique:machines,machine_code,' . $machine->id,
            'description'       => 'nullable|string',
            'capacity_per_hour' => 'required|numeric|min:1',
            'status'            => 'required|in:active,idle,maintenance,offline',
            'location'          => 'nullable|string|max:255',
        ]);

        $machine->update($request->all());
        return redirect()->route('machines.index')->with('success', 'Machine updated successfully!');
    }

    public function destroy(Machine $machine)
    {
        $machine->delete();
        return redirect()->route('machines.index')->with('success', 'Machine deleted.');
    }

    public function toggleMaintenance(Machine $machine)
    {
        $machine->status = $machine->status === 'maintenance' ? 'idle' : 'maintenance';
        $machine->save();
        return back()->with('success', 'Machine maintenance status updated.');
    }
}
