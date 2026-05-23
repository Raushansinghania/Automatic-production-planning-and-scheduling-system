<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\ProductionOrder;
use App\Models\Schedule;
use App\Models\Product;
use App\Models\Material;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $latestOrder = ProductionOrder::latest()->first();
        $completedOrder = ProductionOrder::where('status', 'completed')->latest()->first();

        $maintenanceMachine = null;
        $hasHealthScore = Schema::hasColumn('machines', 'health_score');
        $hasNextMaintenance = Schema::hasColumn('machines', 'next_maintenance_at');

        if ($hasHealthScore || $hasNextMaintenance) {
            $maintenanceMachineQuery = Machine::query();

            if ($hasHealthScore) {
                $maintenanceMachineQuery->where('health_score', '<', 50);
            }

            if ($hasNextMaintenance) {
                $maintenanceMachineQuery->when($hasHealthScore, function ($query) {
                    return $query->orWhere(function ($query) {
                        $query->whereNotNull('next_maintenance_at')
                              ->where('next_maintenance_at', '<', now());
                    });
                }, function ($query) {
                    return $query->whereNotNull('next_maintenance_at')
                                 ->where('next_maintenance_at', '<', now());
                });
            }

            $maintenanceMachine = $maintenanceMachineQuery->first();
        }

        $hasStockLevel = Schema::hasColumn('materials', 'stock_level');
        $hasMinStockLevel = Schema::hasColumn('materials', 'min_stock_level');
        $hasMaterialStatus = Schema::hasColumn('materials', 'status');

        $lowMaterial = null;
        if ($hasStockLevel && $hasMinStockLevel) {
            $lowMaterial = Material::where('stock_level', '<=', DB::raw('min_stock_level'))
                ->orWhereIn('status', ['low_stock', 'out_of_stock'])
                ->first();
        } elseif ($hasMaterialStatus) {
            $lowMaterial = Material::whereIn('status', ['low_stock', 'out_of_stock'])->first();
        }

        $notifications = collect();

        if ($latestOrder) {
            $notifications->push([
                'message' => '🔔 New order received: ' . $latestOrder->order_number,
                'time' => $latestOrder->created_at->diffForHumans(),
                'url' => route('orders.show', $latestOrder),
            ]);
        }

        if ($maintenanceMachine) {
            $notifications->push([
                'message' => '🔔 ' . $maintenanceMachine->name . ' needs maintenance',
                'time' => $maintenanceMachine->updated_at ? $maintenanceMachine->updated_at->diffForHumans() : 'Just now',
                'url' => route('machines.show', $maintenanceMachine),
            ]);
        }

        if ($lowMaterial) {
            $notifications->push([
                'message' => '🔔 ' . $lowMaterial->name . ' inventory low',
                'time' => $lowMaterial->updated_at ? $lowMaterial->updated_at->diffForHumans() : 'Just now',
                'url' => route('materials.index'),
            ]);
        }

        if ($completedOrder) {
            $notifications->push([
                'message' => '🔔 Production completed: ' . $completedOrder->order_number,
                'time' => $completedOrder->updated_at->diffForHumans(),
                'url' => route('orders.show', $completedOrder),
            ]);
        }

        if ($notifications->isEmpty()) {
            $notifications = collect([
                ['message' => '🔔 New order received', 'time' => 'Just now', 'url' => route('orders.index')],
                ['message' => '🔔 Sewing Pro 2 needs maintenance', 'time' => '1h ago', 'url' => route('machines.index')],
                ['message' => '🔔 Inventory low', 'time' => '2h ago', 'url' => route('materials.index')],
                ['message' => '🔔 Production completed', 'time' => '3h ago', 'url' => route('orders.index')],
            ]);
        }

        $stats = [
            'total_products'     => Product::count(),
            'total_orders'       => ProductionOrder::count(),
            'pending_orders'     => ProductionOrder::where('status', 'pending')->count(),
            'scheduled_orders'   => ProductionOrder::where('status', 'scheduled')->count(),
            'in_progress_orders' => ProductionOrder::where('status', 'in_progress')->count(),
            'completed_orders'   => ProductionOrder::where('status', 'completed')->count(),
            'active_machines'    => Machine::whereIn('status', ['active', 'idle'])->count(),
            'total_machines'     => Machine::count(),
            'overdue_orders'     => ProductionOrder::where('due_date', '<', now())
                                    ->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'total_users'        => User::count(),
        ];

        $recentOrders = ProductionOrder::with(['productSize.product', 'creator'])
            ->latest()
            ->take(10)
            ->get();

        $todaySchedules = Schedule::with(['machine', 'productionOrder.productSize.product'])
            ->whereDate('start_time', today())
            ->orWhereDate('end_time', today())
            ->get();

        $machineUtilization = Machine::withCount(['schedules as active_schedule_count' => function ($q) {
            $q->whereIn('status', ['scheduled', 'in_progress']);
        }])->get();

        // Chart Data: Production Trends (Last 7 Days)
        $productionTrends = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $productionTrends[] = [
                'date' => now()->subDays($i)->format('d M'),
                'count' => ProductionOrder::whereDate('created_at', $date)->count()
            ];
        }

        // Chart Data: Machine Efficiency (Mocked for UI demo)
        $efficiencyData = $machineUtilization->map(function($m) {
            return [
                'name' => $m->name,
                'efficiency' => rand(60, 95) // Real logic would calculate based on actual vs scheduled time
            ];
        });

        return view('dashboard', compact(
            'stats', 
            'recentOrders', 
            'todaySchedules', 
            'machineUtilization',
            'productionTrends',
            'efficiencyData',
            'notifications'
        ));
    }
}
