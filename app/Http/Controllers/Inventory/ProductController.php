<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockMovementRequest;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\InventoryMovement;
use App\Models\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    use AuthorizesRequests;
    public function index(): Response
    {
        $this->authorize('viewAny', Product::class);

        $products = Product::query()
            ->with(['category', 'brand', 'supplier', 'creator'])
            ->latest()
            ->paginate(10);

        return Inertia::render('Inventory/Products/Index', [
            'products' => $products,
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Product::class);

        return Inertia::render('Inventory/Products/Create', [
            'categories' => \App\Models\Category::query()->orderBy('name')->get(),
            'brands' => \App\Models\Brand::query()->orderBy('name')->get(),
            'suppliers' => \App\Models\Supplier::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create([
            ...$data,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()->route('inventory.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): Response
    {
        $this->authorize('update', $product);

        return Inertia::render('Inventory/Products/Edit', [
            'product' => $product->load(['category', 'brand', 'supplier']),
            'categories' => \App\Models\Category::query()->orderBy('name')->get(),
            'brands' => \App\Models\Brand::query()->orderBy('name')->get(),
            'suppliers' => \App\Models\Supplier::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        $oldQuantity = (int) $product->quantity;
        $newQuantity = (int) $request->validated('quantity');
        $quantityDelta = $newQuantity - $oldQuantity;

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->fill([
            ...$data,
            'updated_by' => $request->user()->id,
        ]);
        $product->save();

        if ($quantityDelta !== 0) {
            InventoryMovement::create([
                'product_id' => $product->id,
                'type' => 'adjustment',
                'quantity' => abs($quantityDelta),
                'notes' => $quantityDelta > 0 ? 'Stock increased' : 'Stock decreased',
                'created_by' => $request->user()->id,
            ]);
        }

        return redirect()->route('inventory.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorize('delete', $product);

        $product->delete();

        return redirect()->route('inventory.products.index')->with('success', 'Product deleted successfully.');
    }

    public function stockIn(StockMovementRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        $quantity = (int) $request->validated('quantity');
        $product->quantity += $quantity;
        $product->updated_by = $request->user()->id;
        $product->save();

        InventoryMovement::create([
            'product_id' => $product->id,
            'type' => 'stock_in',
            'quantity' => $quantity,
            'notes' => $request->validated('notes'),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('inventory.products.index')->with('success', 'Stock added successfully.');
    }

    public function stockOut(StockMovementRequest $request, Product $product): RedirectResponse
    {
        $this->authorize('update', $product);

        $quantity = (int) $request->validated('quantity');
        $product->quantity = max(0, $product->quantity - $quantity);
        $product->updated_by = $request->user()->id;
        $product->save();

        InventoryMovement::create([
            'product_id' => $product->id,
            'type' => 'stock_out',
            'quantity' => $quantity,
            'notes' => $request->validated('notes'),
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('inventory.products.index')->with('success', 'Stock removed successfully.');
    }
}
