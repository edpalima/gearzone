<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@gearzone.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'staff@gearzone.test'],
            [
                'name' => 'Staff User',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@gearzone.test'],
            [
                'name' => 'Customer User',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        $categoryBrake = Category::firstOrCreate(['slug' => 'brakes'], ['name' => 'Brakes']);
        $categoryEngine = Category::firstOrCreate(['slug' => 'engine'], ['name' => 'Engine']);
        $categorySuspension = Category::firstOrCreate(['slug' => 'suspension'], ['name' => 'Suspension']);
        $categoryLighting = Category::firstOrCreate(['slug' => 'lighting'], ['name' => 'Lighting']);

        $brandA = Brand::firstOrCreate(['slug' => 'trw'], ['name' => 'TRW']);
        $brandB = Brand::firstOrCreate(['slug' => 'bosch'], ['name' => 'Bosch']);
        $brandC = Brand::firstOrCreate(['slug' => 'kyb'], ['name' => 'KYB']);
        $brandD = Brand::firstOrCreate(['slug' => 'philips'], ['name' => 'Philips']);

        $supplier = Supplier::firstOrCreate(
            ['email' => 'sales@autoparts.test'],
            ['name' => 'Auto Parts Supply', 'contact_person' => 'Miguel Reyes', 'phone' => '09171234567', 'status' => 'active']
        );

        $products = [
            ['sku' => 'BRK-001', 'barcode' => '1111111111111', 'name' => 'Brake Pad Set', 'description' => 'Durable brake pad set for daily driving.', 'category_id' => $categoryBrake->id, 'brand_id' => $brandA->id, 'cost_price' => 1800, 'selling_price' => 2800, 'quantity' => 12, 'minimum_stock' => 3, 'location' => 'A-01'],
            ['sku' => 'ENG-001', 'barcode' => '2222222222222', 'name' => 'Spark Plug Kit', 'description' => 'High-performance spark plug kit for engine efficiency.', 'category_id' => $categoryEngine->id, 'brand_id' => $brandB->id, 'cost_price' => 1200, 'selling_price' => 2200, 'quantity' => 8, 'minimum_stock' => 2, 'location' => 'B-02'],
            ['sku' => 'SUS-001', 'barcode' => '3333333333333', 'name' => 'Shock Absorber', 'description' => 'Reliable shock absorber for smoother ride control.', 'category_id' => $categorySuspension->id, 'brand_id' => $brandC->id, 'cost_price' => 2500, 'selling_price' => 3900, 'quantity' => 5, 'minimum_stock' => 2, 'location' => 'C-03'],
            ['sku' => 'LGT-001', 'barcode' => '4444444444444', 'name' => 'Headlight Assembly', 'description' => 'Bright replacement headlight assembly with OEM-style fit.', 'category_id' => $categoryLighting->id, 'brand_id' => $brandD->id, 'cost_price' => 3200, 'selling_price' => 4800, 'quantity' => 6, 'minimum_stock' => 2, 'location' => 'D-04'],
            ['sku' => 'BRK-002', 'barcode' => '5555555555555', 'name' => 'Ceramic Brake Rotor', 'description' => 'Premium rotor set for improved heat resistance and brake feel.', 'category_id' => $categoryBrake->id, 'brand_id' => $brandA->id, 'cost_price' => 2600, 'selling_price' => 4200, 'quantity' => 9, 'minimum_stock' => 3, 'location' => 'A-02'],
            ['sku' => 'ENG-002', 'barcode' => '6666666666666', 'name' => 'Air Filter Cartridge', 'description' => 'Clean air intake for stronger fuel efficiency and engine protection.', 'category_id' => $categoryEngine->id, 'brand_id' => $brandB->id, 'cost_price' => 950, 'selling_price' => 1550, 'quantity' => 14, 'minimum_stock' => 4, 'location' => 'B-05'],
            ['sku' => 'SUS-002', 'barcode' => '7777777777777', 'name' => 'Strut Mount Kit', 'description' => 'Complete strut mount set for front suspension durability.', 'category_id' => $categorySuspension->id, 'brand_id' => $brandC->id, 'cost_price' => 2200, 'selling_price' => 3600, 'quantity' => 7, 'minimum_stock' => 2, 'location' => 'C-04'],
            ['sku' => 'LGT-002', 'barcode' => '8888888888888', 'name' => 'LED Fog Light', 'description' => 'Weather-resistant fog light with brighter road visibility.', 'category_id' => $categoryLighting->id, 'brand_id' => $brandD->id, 'cost_price' => 1600, 'selling_price' => 2600, 'quantity' => 10, 'minimum_stock' => 3, 'location' => 'D-05'],
            ['sku' => 'ENG-003', 'barcode' => '9999999999999', 'name' => 'Timing Belt Kit', 'description' => 'Reliable timing belt kit for routine engine maintenance.', 'category_id' => $categoryEngine->id, 'brand_id' => $brandB->id, 'cost_price' => 3400, 'selling_price' => 5200, 'quantity' => 4, 'minimum_stock' => 2, 'location' => 'B-06'],
            ['sku' => 'BRK-003', 'barcode' => '1010101010101', 'name' => 'Brake Fluid Bottle', 'description' => 'High-performance brake fluid for safe and consistent stopping.', 'category_id' => $categoryBrake->id, 'brand_id' => $brandA->id, 'cost_price' => 650, 'selling_price' => 1100, 'quantity' => 15, 'minimum_stock' => 5, 'location' => 'A-03'],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['sku' => $product['sku']],
                [
                    ...$product,
                    'supplier_id' => $supplier->id,
                    'status' => 'active',
                    'created_by' => 1,
                    'updated_by' => 1,
                ]
            );
        }
    }
}
