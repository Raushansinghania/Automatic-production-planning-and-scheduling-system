<?php

namespace App\Services;

use App\Models\Machine;
use App\Models\ProductionOrder;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AutoSchedulerService
{
    /**
     * Auto-schedule all pending production orders optimally.
     * - Picks the machine with the earliest availability.
     * - Orders by priority (urgent > high > normal > low) then due_date.
     */
    public function scheduleAll(): array
    {
        $pendingOrders = ProductionOrder::where('status', 'pending')
            ->with('productSize')
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'normal', 'low')")
            ->orderBy('due_date')
            ->get();

        $machines = Machine::whereIn('status', ['active', 'idle'])->get();

        if ($machines->isEmpty()) {
            return ['success' => false, 'message' => 'No active machines available for scheduling.'];
        }

        $scheduled = 0;
        $failed    = 0;

        foreach ($pendingOrders as $order) {
            $result = $this->scheduleOrder($order, $machines);
            $result ? $scheduled++ : $failed++;
        }

        return [
            'success'   => true,
            'scheduled' => $scheduled,
            'failed'    => $failed,
            'message'   => "$scheduled order(s) scheduled successfully. $failed could not be scheduled.",
        ];
    }

    /**
     * Schedule a single production order to the best available machine.
     */
    public function scheduleOrder(ProductionOrder $order, Collection $machines = null): bool
    {
        if (!$machines) {
            $machines = Machine::whereIn('status', ['active', 'idle'])->get();
        }

        if ($machines->isEmpty()) {
            return false;
        }

        // Find machine with earliest end time (most available)
        $bestMachine   = null;
        $earliestStart = null;

        foreach ($machines as $machine) {
            $availableFrom = $machine->getNextAvailableTime();
            if ($earliestStart === null || $availableFrom->lt($earliestStart)) {
                $earliestStart = $availableFrom;
                $bestMachine   = $machine;
            }
        }

        if (!$bestMachine) {
            return false;
        }

        // Calculate time required (hours = quantity / capacity_per_hour)
        $hoursRequired = $order->quantity_required / $bestMachine->capacity_per_hour;
        $startTime     = $earliestStart->max(now());
        $endTime       = $startTime->copy()->addHours($hoursRequired);

        Schedule::create([
            'production_order_id' => $order->id,
            'machine_id'          => $bestMachine->id,
            'start_time'          => $startTime,
            'end_time'            => $endTime,
            'status'              => 'scheduled',
            'notes'               => 'Auto-scheduled by system',
        ]);

        $order->update(['status' => 'scheduled']);
        $bestMachine->update(['status' => 'active']);

        return true;
    }
}
