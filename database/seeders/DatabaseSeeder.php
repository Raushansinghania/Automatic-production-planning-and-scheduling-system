<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Shift;
use App\Models\Attendance;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\Machine;
use App\Models\ProductionOrder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Admin User ---
        User::create([
            'name'       => 'Super Admin',
            'email'      => 'admin@plansmart.com',
            'password'   => Hash::make('password'),
            'role'       => 'admin',
            'department' => 'Management',
            'is_active'  => true,
        ]);

        // --- Manager ---
        User::create([
            'name'       => 'Jane Manager',
            'email'      => 'manager@plansmart.com',
            'password'   => Hash::make('password'),
            'role'       => 'manager',
            'department' => 'Production',
            'is_active'  => true,
        ]);

        // --- Operator ---
        $operator = User::create([
            'name'       => 'Bob Operator',
            'email'      => 'operator@plansmart.com',
            'password'   => Hash::make('password'),
            'role'       => 'operator',
            'department' => 'Floor A',
            'is_active'  => true,
        ]);

        // --- Shifts ---
        $morning = Shift::create(['name' => 'Morning', 'start_time' => '08:00', 'end_time' => '16:00']);
        $evening = Shift::create(['name' => 'Evening', 'start_time' => '16:00', 'end_time' => '00:00']);
        $night   = Shift::create(['name' => 'Night',   'start_time' => '00:00', 'end_time' => '08:00']);

        $operator->shift_id = $morning->id;
        $operator->saveQuietly();

        // --- Sample Attendance ---
        Attendance::create([
            'user_id'    => $operator->id,
            'date'       => today()->subDays(1),
            'status'     => 'present',
            'check_in'   => '08:02',
            'check_out'  => '16:15',
            'notes'      => 'QR scan completed',
            'created_by' => 2,
        ]);

        Attendance::create([
            'user_id'    => $operator->id,
            'date'       => today(),
            'status'     => 'late',
            'check_in'   => '08:24',
            'check_out'  => null,
            'notes'      => 'Verified by QR terminal',
            'created_by' => 2,
        ]);

        // --- Products ---
        $shirt = Product::create(['name' => 'Classic T-Shirt', 'sku' => 'TSH-001', 'category' => 'Apparel', 'unit' => 'pcs', 'description' => 'Premium cotton t-shirt']);
        $pant  = Product::create(['name' => 'Cargo Pants',    'sku' => 'PNT-001', 'category' => 'Apparel', 'unit' => 'pcs', 'description' => 'Durable cargo pants']);
        $bag   = Product::create(['name' => 'Tote Bag',       'sku' => 'BAG-001', 'category' => 'Accessories', 'unit' => 'pcs', 'description' => 'Eco-friendly tote bag']);

        // --- Sizes ---
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        foreach ($sizes as $label) {
            ProductSize::create(['product_id' => $shirt->id, 'size_label' => $label, 'unit' => 'cm', 'stock_quantity' => rand(5, 200), 'min_stock_level' => 20]);
        }
        foreach (['S', 'M', 'L', 'XL'] as $label) {
            ProductSize::create(['product_id' => $pant->id, 'size_label' => $label, 'unit' => 'cm', 'stock_quantity' => rand(10, 150), 'min_stock_level' => 15]);
        }
        foreach (['Standard', 'Large'] as $label) {
            ProductSize::create(['product_id' => $bag->id, 'size_label' => $label, 'unit' => 'cm', 'stock_quantity' => rand(20, 100), 'min_stock_level' => 10]);
        }

        // --- Machines ---
        Machine::create(['name' => 'Cutter Alpha',  'machine_code' => 'MCH-001', 'capacity_per_hour' => 120, 'status' => 'active',  'location' => 'Hall A']);
        Machine::create(['name' => 'Sewing Pro 1',  'machine_code' => 'MCH-002', 'capacity_per_hour' => 80,  'status' => 'idle',    'location' => 'Hall B']);
        Machine::create(['name' => 'Sewing Pro 2',  'machine_code' => 'MCH-003', 'capacity_per_hour' => 80,  'status' => 'idle',    'location' => 'Hall B']);
        Machine::create(['name' => 'Packaging Unit','machine_code' => 'MCH-004', 'capacity_per_hour' => 200, 'status' => 'active',  'location' => 'Hall C']);
        Machine::create(['name' => 'Finishing Line', 'machine_code' => 'MCH-005', 'capacity_per_hour' => 60,  'status' => 'maintenance', 'location' => 'Hall A']);

        // --- Production Orders ---
        $allSizes = ProductSize::all();
        $priorities = ['low', 'normal', 'high', 'urgent'];
        for ($i = 1; $i <= 10; $i++) {
            ProductionOrder::create([
                'product_size_id'  => $allSizes->random()->id,
                'created_by'       => 2,
                'quantity_required'=> rand(100, 2000),
                'priority'         => $priorities[array_rand($priorities)],
                'due_date'         => now()->addDays(rand(1, 30)),
                'status'           => 'pending',
                'notes'            => 'Seeded order #' . $i,
            ]);
        }
    }
}
