<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    // add some items
    public function run(): void
    {
        Item::create(['name' => 'Notebook', 'price' => 3.50, 'stock' => 20]);
        Item::create(['name' => 'Pen', 'price' => 1.25, 'stock' => 100]);
        Item::create(['name' => 'Eraser', 'price' => 0.75, 'stock' => 50]);
        Item::create(['name' => 'Ruler', 'price' => 2.00, 'stock' => 35]);
        Item::create(['name' => 'Backpack', 'price' => 25.00, 'stock' => 10]);
    }
}