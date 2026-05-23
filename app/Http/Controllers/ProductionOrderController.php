<?php

namespace App\Http\Controllers;

use App\Models\ProductionOrder;
use App\Models\ProductSize;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductionOrderController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductionOrder::with(['productSize.product', 'creator']);

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->priority) {
            $query->where('priority', $request->priority);
        }
        if ($request->search) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        $orders = $query->orderByRaw("FIELD(priority, 'urgent','high','normal','low')")
                        ->orderBy('due_date')
                        ->paginate(15)
                        ->withQueryString();

        $statuses   = ['pending', 'scheduled', 'in_progress', 'completed', 'cancelled'];
        $priorities = ['urgent', 'high', 'normal', 'low'];

        return view('orders.index', compact('orders', 'statuses', 'priorities'));
    }

    public function create()
    {
        $products = Product::with('activeSizes')->where('is_active', true)->get();
        return view('orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_size_id'  => 'required|exists:product_sizes,id',
            'quantity_required'=> 'required|integer|min:1',
            'priority'         => 'required|in:low,normal,high,urgent',
            'due_date'         => 'required|date|after_or_equal:today',
            'notes'            => 'nullable|string',
        ]);

        $order = ProductionOrder::create([
            ...$request->all(),
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('orders.index')->with('success', "Order {$order->order_number} created successfully!");
    }

    public function show(ProductionOrder $order)
    {
        $order->load(['productSize.product', 'creator', 'schedules.machine']);
        return view('orders.show', compact('order'));
    }

    public function edit(ProductionOrder $order)
    {
        $products = Product::with('activeSizes')->where('is_active', true)->get();
        return view('orders.edit', compact('order', 'products'));
    }

    public function update(Request $request, ProductionOrder $order)
    {
        $request->validate([
            'quantity_required' => 'required|integer|min:1',
            'quantity_produced'  => 'nullable|integer|min:0',
            'priority'           => 'required|in:low,normal,high,urgent',
            'status'             => 'required|in:pending,scheduled,in_progress,completed,cancelled',
            'due_date'           => 'required|date',
            'notes'              => 'nullable|string',
        ]);

        $order->update($request->all());
        return redirect()->route('orders.show', $order)->with('success', 'Order updated successfully!');
    }

    public function destroy(ProductionOrder $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted.');
    }
}
