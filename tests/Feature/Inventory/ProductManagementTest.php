<?php

namespace Tests\Feature\Inventory;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();
        $brand = Brand::factory()->create();
        $supplier = Supplier::factory()->create();

        $response = $this->actingAs($admin)->post(route('inventory.products.store'), [
            'sku' => 'SKU-1001',
            'barcode' => '1234567890123',
            'name' => 'Brake Pad',
            'description' => 'High performance brake pad',
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'supplier_id' => $supplier->id,
            'cost_price' => 1500,
            'selling_price' => 2500,
            'quantity' => 12,
            'minimum_stock' => 3,
            'location' => 'A-01',
            'status' => 'active',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'sku' => 'SKU-1001',
            'name' => 'Brake Pad',
            'quantity' => 12,
        ]);
    }

    public function test_admin_can_update_product_and_record_stock_adjustment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create(['quantity' => 10]);

        $response = $this->actingAs($admin)->put(route('inventory.products.update', $product), [
            'sku' => $product->sku,
            'name' => 'Updated Brake Pad',
            'cost_price' => 1600,
            'selling_price' => 2600,
            'quantity' => 15,
            'minimum_stock' => 4,
            'status' => 'active',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Brake Pad',
            'quantity' => 15,
        ]);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'adjustment',
            'quantity' => 5,
        ]);
    }

    public function test_admin_can_record_stock_in_and_stock_out(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create(['quantity' => 5]);

        $stockInResponse = $this->actingAs($admin)->post(route('inventory.products.stock-in', $product), [
            'quantity' => 8,
            'notes' => 'Supplier delivery',
        ]);

        $stockInResponse->assertRedirect();

        $stockOutResponse = $this->actingAs($admin)->post(route('inventory.products.stock-out', $product), [
            'quantity' => 3,
            'notes' => 'Customer sale',
        ]);

        $stockOutResponse->assertRedirect();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 10,
        ]);

        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'stock_in',
            'quantity' => 8,
        ]);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'stock_out',
            'quantity' => 3,
        ]);
    }

    public function test_staff_can_access_staff_inventory_workflow(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);

        $response = $this->actingAs($staff)->get(route('staff.inventory'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('RoleDashboards/StaffInventoryWorkflow'));
    }

    public function test_admin_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('RoleDashboards/AdminDashboard'));
    }

    public function test_customer_can_access_shop_page(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $response = $this->actingAs($customer)->get(route('customer.shop'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('Customer/Shop/Index'));
    }

    public function test_staff_can_record_a_sale(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $product = Product::factory()->create(['quantity' => 10]);

        $response = $this->actingAs($staff)->post(route('staff.sales.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
            'notes' => 'Customer purchase',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 8,
        ]);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'stock_out',
            'quantity' => 2,
            'notes' => 'Customer purchase',
        ]);
    }
}
