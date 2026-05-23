<?php

namespace App\Http\Controllers;

use App\Services\AutoSchedulerService;
use App\Models\ProductionOrder;
use Illuminate\Http\Request;

class SchedulerController extends Controller
{
    public function __construct(private AutoSchedulerService $scheduler) {}

    public function run()
    {
        $result = $this->scheduler->scheduleAll();
        $type   = $result['success'] ? 'success' : 'error';
        return redirect()->back()->with($type, $result['message']);
    }

    public function scheduleOne(Request $request)
    {
        $request->validate(['order_id' => 'required|exists:production_orders,id']);
        $order  = ProductionOrder::findOrFail($request->order_id);
        $result = $this->scheduler->scheduleOrder($order);

        if ($result) {
            return redirect()->back()->with('success', "Order {$order->order_number} scheduled successfully!");
        }
        return redirect()->back()->with('error', 'No available machines. Please add or activate machines first.');
    }
}
