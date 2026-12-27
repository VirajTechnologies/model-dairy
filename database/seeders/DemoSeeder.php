<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductUnit;
use App\Models\Setting;
use App\Models\Shop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ProductCategory::query()->pluck('id', 'name');

        foreach ([
            '500 ml Pouch',
            '1 Litre Pack',
            '400 g Cup',
            '200 ml Pack',
            '80 g Cup',
            '200 g Pack',
            '1 kg Pouch',
            '300 g Pack',
        ] as $unitName) {
            ProductUnit::query()->firstOrCreate(
                ['name' => $unitName],
                ['code' => ProductUnit::nextCode(), 'status' => 'Active']
            );
        }

        $units = ProductUnit::query()->pluck('id', 'name');

        $employees = collect([
            ['emp_code' => 'EMP-104', 'name' => 'Rajesh Kumar', 'phone' => '9876543210', 'username' => 'rajesh.k', 'pin' => '4829', 'printer_status' => 'Online', 'status' => 'Active'],
            ['emp_code' => 'EMP-105', 'name' => 'Suresh Verma', 'phone' => '9876511220', 'username' => 'suresh.v', 'pin' => '1234', 'printer_status' => 'Online', 'status' => 'Active'],
            ['emp_code' => 'EMP-106', 'name' => 'Anitha Rao', 'phone' => '9876522330', 'username' => 'anitha.r', 'pin' => '1234', 'printer_status' => 'Online', 'status' => 'Active'],
            ['emp_code' => 'EMP-107', 'name' => 'Vikram Singh', 'phone' => '9876533440', 'username' => 'vikram.s', 'pin' => '1234', 'printer_status' => 'Offline', 'status' => 'Inactive'],
        ])->map(fn ($row) => Employee::query()->firstOrCreate(['emp_code' => $row['emp_code']], $row))->keyBy('emp_code');

        $products = collect([
            ['sku' => 'PRD-101', 'name' => 'Full Cream Milk', 'unit' => '500 ml Pouch', 'category' => 'Milk', 'mrp' => 34, 'price' => 32, 'status' => 'In Stock', 'image' => null],
            ['sku' => 'PRD-102', 'name' => 'Toned Milk', 'unit' => '500 ml Pouch', 'category' => 'Milk', 'mrp' => 28, 'price' => 26, 'status' => 'In Stock', 'image' => null],
            ['sku' => 'PRD-103', 'name' => 'Double Toned Milk', 'unit' => '1 Litre Pack', 'category' => 'Milk', 'mrp' => 50, 'price' => 48, 'status' => 'In Stock', 'image' => null],
            ['sku' => 'PRD-104', 'name' => 'Fresh Farm Curd', 'unit' => '400 g Cup', 'category' => 'Milk', 'mrp' => 40, 'price' => 38, 'status' => 'In Stock', 'image' => 'assets/products/fresh-curd.jpg'],
            ['sku' => 'PRD-105', 'name' => 'Masala Buttermilk', 'unit' => '200 ml Pack', 'category' => 'Milk', 'mrp' => 16, 'price' => 15, 'status' => 'In Stock', 'image' => null],
            ['sku' => 'PRD-106', 'name' => 'Instant Poha Cup', 'unit' => '80 g Cup', 'category' => 'Instant Food', 'mrp' => 38, 'price' => 35, 'status' => 'In Stock', 'image' => 'assets/products/instant-poha.jpg'],
            ['sku' => 'PRD-107', 'name' => 'Instant Upma Mix', 'unit' => '200 g Pack', 'category' => 'Instant Food', 'mrp' => 60, 'price' => 55, 'status' => 'In Stock', 'image' => 'assets/products/instant-upma.jpg'],
            ['sku' => 'PRD-108', 'name' => 'Instant Idli & Dosa Batter', 'unit' => '1 kg Pouch', 'category' => 'Instant Food', 'mrp' => 90, 'price' => 85, 'status' => 'In Stock', 'image' => null],
            ['sku' => 'PRD-109', 'name' => 'Ready-to-Eat Paneer Masala', 'unit' => '300 g Pack', 'category' => 'Instant Food', 'mrp' => 130, 'price' => 120, 'status' => 'Low Stock', 'image' => null],
        ])->map(function ($row) use ($categories, $units) {
            $row['category_id'] = $categories[$row['category']] ?? null;
            $row['unit_id'] = $units[$row['unit']] ?? null;
            $row['availability'] = 'Active';
            $product = Product::query()->firstOrCreate(['sku' => $row['sku']], $row);
            if ($product->mrp === null) {
                $product->update(['mrp' => $row['mrp']]);
            }

            return $product;
        })->keyBy('sku');

        $shops = collect([
            ['shop_code' => 'SHP-201', 'name' => 'Sri Lakshmi Super Mart', 'owner' => 'Venkatesh Rao', 'phone' => '9845011223', 'city' => 'Bengaluru', 'address' => 'MG Road', 'credit_due' => 0, 'last_paid_on' => '2026-12-20'],
            ['shop_code' => 'SHP-202', 'name' => 'Annapurna Dairy & Bakery', 'owner' => 'Suresh Nair', 'phone' => '9845022334', 'city' => 'Bengaluru', 'address' => 'Indiranagar', 'credit_due' => 4820, 'last_paid_on' => '2026-12-14'],
            ['shop_code' => 'SHP-203', 'name' => 'Ganesh Provision Store', 'owner' => 'Mahesh Gowda', 'phone' => '9845033445', 'city' => 'Bengaluru', 'address' => 'Jayanagar', 'credit_due' => 7500, 'last_paid_on' => '2026-12-10'],
            ['shop_code' => 'SHP-204', 'name' => 'Fresh Mart Hypermarket', 'owner' => 'Kavitha Shetty', 'phone' => '9845044556', 'city' => 'Bengaluru', 'address' => 'Koramangala', 'credit_due' => 14200, 'last_paid_on' => '2026-12-02'],
            ['shop_code' => 'SHP-205', 'name' => 'Balaji Milk Parlour', 'owner' => 'Ramesh Babu', 'phone' => '9845055667', 'city' => 'Bengaluru', 'address' => 'BTM Layout', 'credit_due' => 2150, 'last_paid_on' => '2026-12-15'],
        ])->map(fn ($row) => Shop::query()->firstOrCreate(['shop_code' => $row['shop_code']], $row))->keyBy('shop_code');

        if (Order::query()->exists()) {
            return;
        }

        $orders = [
            ['receipt' => 'MD-2026-8812', 'at' => '2026-12-17 17:20:00', 'shop' => 'SHP-202', 'emp' => 'EMP-104', 'pay' => 'Credit', 'items' => ['PRD-101' => 20, 'PRD-104' => 10, 'PRD-102' => 15]],
            ['receipt' => 'MD-2026-8839', 'at' => '2026-12-18 09:42:00', 'shop' => 'SHP-203', 'emp' => 'EMP-105', 'pay' => 'UPI', 'items' => ['PRD-101' => 24, 'PRD-105' => 20, 'PRD-106' => 12]],
            ['receipt' => 'MD-2026-8840', 'at' => '2026-12-18 10:05:00', 'shop' => 'SHP-205', 'emp' => 'EMP-106', 'pay' => 'Cash', 'items' => ['PRD-102' => 30, 'PRD-104' => 8, 'PRD-107' => 6]],
            ['receipt' => 'MD-2026-8841', 'at' => '2026-12-18 11:15:00', 'shop' => 'SHP-204', 'emp' => 'EMP-105', 'pay' => 'UPI', 'items' => ['PRD-101' => 40, 'PRD-103' => 20, 'PRD-108' => 10, 'PRD-109' => 6]],
            ['receipt' => 'MD-2026-8842', 'at' => '2026-12-18 12:24:00', 'shop' => 'SHP-201', 'emp' => 'EMP-104', 'pay' => 'Cash', 'items' => ['PRD-101' => 20, 'PRD-104' => 10, 'PRD-106' => 4]],
            ['receipt' => 'MD-2026-8843', 'at' => now()->setTime(8, 15)->toDateTimeString(), 'shop' => 'SHP-201', 'emp' => 'EMP-104', 'pay' => 'Cash', 'items' => ['PRD-101' => 18, 'PRD-102' => 12]],
            ['receipt' => 'MD-2026-8844', 'at' => now()->setTime(9, 40)->toDateTimeString(), 'shop' => 'SHP-203', 'emp' => 'EMP-105', 'pay' => 'UPI', 'items' => ['PRD-104' => 16, 'PRD-107' => 8, 'PRD-105' => 10]],
            ['receipt' => 'MD-2026-8845', 'at' => now()->setTime(10, 20)->toDateTimeString(), 'shop' => 'SHP-205', 'emp' => 'EMP-106', 'pay' => 'Cash', 'items' => ['PRD-102' => 20, 'PRD-106' => 6]],
        ];

        foreach ($orders as $row) {
            $shop = $shops[$row['shop']];
            $lines = [];
            $subtotal = 0;
            $units = 0;
            foreach ($row['items'] as $sku => $qty) {
                $product = $products[$sku];
                $amount = $qty * (float) $product->price;
                $subtotal += $amount;
                $units += $qty;
                $lines[] = compact('product', 'qty', 'amount');
            }
            $created = Carbon::parse($row['at']);

            $order = Order::query()->create([
                'receipt_no' => $row['receipt'],
                'shop_id' => $shop->id,
                'employee_id' => $employees[$row['emp']]->id,
                'payment_mode' => $row['pay'],
                'subtotal' => $subtotal,
                'discount_percent' => 0,
                'discount_amount' => 0,
                'total' => $subtotal,
                'items_count' => count($lines),
                'units_count' => $units,
                'status' => 'Confirmed',
                'created_at' => $created,
                'updated_at' => $created,
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'unit' => $line['product']->unit,
                    'qty' => $line['qty'],
                    'rate' => $line['product']->price,
                    'amount' => $line['amount'],
                    'created_at' => $created,
                    'updated_at' => $created,
                ]);
            }
        }

        Setting::putMany(['receipt_next' => '8846']);

        if (AuditLog::query()->doesntExist()) {
            AuditLog::query()->create(['actor' => 'Admin Manager', 'action' => 'Updated Image', 'target' => 'Fresh Farm Curd (PRD-104)', 'detail' => 'Uploaded new studio photo']);
            AuditLog::query()->create(['actor' => 'Admin Manager', 'action' => 'PIN Reset', 'target' => 'Rajesh Kumar (EMP-104)', 'detail' => 'Sent new 4-digit PIN']);
        }
    }
}
