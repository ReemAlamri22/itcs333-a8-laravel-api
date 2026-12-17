<?php
namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Laptop',    'price' => 350.00, 'stock' => 10],
            ['name' => 'Mouse',     'price' => 5.50,   'stock' => 50],
            ['name' => 'Keyboard',  'price' => 12.00,  'stock' => 30],
            ['name' => 'Monitor',   'price' => 80.00,  'stock' => 15],
            ['name' => 'USB Cable', 'price' => 1.50,   'stock' => 100],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
