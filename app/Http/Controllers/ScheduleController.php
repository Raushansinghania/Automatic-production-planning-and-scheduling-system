<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Machine;
use App\Models\ProductionOrder;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with(['machine', 'productionOrder.productSize.product']);

        if ($request->machine_id) {
            $query->where('machine_id', $request->machine_id);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->date) {
            $query->whereDate('start_time', $request->date);
        }

        $allSchedules = (clone $query)->orderBy('start_time')->get();
        $schedules = $query->orderBy('start_time')->paginate(20)->withQueryString();
        $machines  = Machine::all();

        return view('schedules.index', compact('schedules', 'allSchedules', 'machines'));
    }

    public function show(Schedule $schedule)
    {
        $schedule->load(['machine', 'productionOrder.productSize.product.creator']);
        return view('schedules.show', compact('schedule'));
    }

    public function edit(Schedule $schedule)
    {
        $machines = Machine::whereIn('status', ['active', 'idle'])->get();
        return view('schedules.edit', compact('schedule', 'machines'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'machine_id' => 'required|exists:machines,id',
            'start_time' => 'required|date',
            'end_time'   => 'required|date|after:start_time',
            'status'     => 'required|in:scheduled,in_progress,completed,cancelled',
            'notes'      => 'nullable|string',
        ]);

        $schedule->update($request->all());

        // Update machine status based on schedules
        $machine = $schedule->machine;
        if ($schedule->status === 'in_progress') {
            $machine->update(['status' => 'active']);
        } elseif ($schedule->status === 'completed') {
            $hasActive = $machine->activeSchedules()->exists();
            if (!$hasActive) {
                $machine->update(['status' => 'idle']);
            }
            // Update order quantity if completed
            $order = $schedule->productionOrder;
            $order->update(['status' => 'completed', 'quantity_produced' => $order->quantity_required]);
        }

        return redirect()->route('schedules.index')->with('success', 'Schedule updated successfully!');
    }

    public function destroy(Schedule $schedule)
    {
        $order = $schedule->productionOrder;
        $schedule->delete();
        $order->update(['status' => 'pending']);
        return redirect()->route('schedules.index')->with('success', 'Schedule removed. Order is back to pending.');
    }

    public function create() {}
    public function store(Request $request) {}
}
