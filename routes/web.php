<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\CustomerCartController;
use App\Http\Controllers\CustomerCheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\Inventory\ProductController;
use App\Http\Controllers\OrderManagementController;
use App\Http\Controllers\SalesController;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'staff') {
            return redirect()->route('staff.dashboard');
        }

        return redirect()->route('customer.shop');
    }

    return Inertia::render('Welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user?->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user?->role === 'staff') {
            return redirect()->route('staff.dashboard');
        }

        return redirect()->route('customer.shop');
    })->name('dashboard');

    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::resource('products', ProductController::class)->except(['show']);
        Route::post('products/{product}/stock-in', [ProductController::class, 'stockIn'])->name('products.stock-in');
        Route::post('products/{product}/stock-out', [ProductController::class, 'stockOut'])->name('products.stock-out');
    });

    Route::get('/admin', function () {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        return Inertia::render('RoleDashboards/AdminDashboard', [
            'dashboardStats' => [
                'products' => Product::count(),
                'orders' => Order::count(),
                'sales' => Order::sum('total_amount'),
            ],
        ]);
    })->name('admin.dashboard');

    Route::get('/staff', function () {
        if (auth()->user()?->role !== 'staff') {
            abort(403);
        }

        return Inertia::render('RoleDashboards/StaffDashboard', [
            'dashboardStats' => [
                'products' => Product::count(),
                'orders' => Order::count(),
                'sales' => Order::sum('total_amount'),
            ],
        ]);
    })->name('staff.dashboard');

    Route::get('/staff/inventory', function () {
        if (auth()->user()?->role !== 'staff') {
            abort(403);
        }

        return Inertia::render('RoleDashboards/StaffInventoryWorkflow');
    })->name('staff.inventory');

    Route::get('/staff/pos', function () {
        if (! in_array(auth()->user()?->role, ['staff', 'admin'], true)) {
            abort(403);
        }

        return Inertia::render('RoleDashboards/StaffPos', [
            'products' =>
                \App\Models\Product::query()
                    ->where('status', 'active')
                    ->where('quantity', '>', 0)
                    ->latest()
                    ->paginate(12),
        ]);
    })->name('staff.pos');

    Route::post('/staff/sales', [SalesController::class, 'store'])->name('staff.sales.store');

    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

    Route::get('/orders', [OrderManagementController::class, 'index'])->name('orders.index');
    Route::put('/orders/{order}', [OrderManagementController::class, 'update'])->name('orders.update');

    Route::get('/customer/shop', function () {
        if (auth()->user()?->role !== 'customer') {
            abort(403);
        }

        return Inertia::render('Customer/Shop/Index', [
            'products' => \App\Models\Product::query()
                ->with('category')
                ->where('status', 'active')
                ->where('quantity', '>', 0)
                ->latest()
                ->paginate(9),
        ]);
    })->name('customer.shop');

    Route::get('/customer/orders', function () {
        if (auth()->user()?->role !== 'customer') {
            abort(403);
        }

        return app(CustomerOrderController::class)->index(request());
    })->name('customer.orders');

    Route::get('/customer/cart', function () {
        if (auth()->user()?->role !== 'customer') {
            abort(403);
        }

        return app(\App\Http\Controllers\CustomerCartController::class)->index();
    })->name('customer.cart');

    Route::post('/customer/cart', function () {
        if (auth()->user()?->role !== 'customer') {
            abort(403);
        }

        return app(\App\Http\Controllers\CustomerCartController::class)->add(request());
    })->name('customer.cart.add');

    Route::delete('/customer/cart/{productId}', function ($productId) {
        if (auth()->user()?->role !== 'customer') {
            abort(403);
        }

        return app(\App\Http\Controllers\CustomerCartController::class)->remove(request(), $productId);
    })->name('customer.cart.remove');

    Route::get('/customer/checkout', function () {
        if (auth()->user()?->role !== 'customer') {
            abort(403);
        }

        return app(\App\Http\Controllers\CustomerCheckoutController::class)->show();
    })->name('customer.checkout');

    Route::post('/customer/checkout', function () {
        if (auth()->user()?->role !== 'customer') {
            abort(403);
        }

        return app(\App\Http\Controllers\CustomerCheckoutController::class)->placeOrder(request());
    })->name('customer.checkout.place');
});
