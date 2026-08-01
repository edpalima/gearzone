<?php

namespace Database\Factories;

use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryMovementFactory extends Factory
{
    protected $model = InventoryMovement::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'type' => 'adjustment',
            'quantity' => $this->faker->numberBetween(1, 10),
            'notes' => $this->faker->sentence(),
            'created_by' => User::factory(),
        ];
    }
}
