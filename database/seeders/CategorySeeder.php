<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Prospect',
            'New Customer',
            'Loyal Customer',
            'VIP',
            'Inactive',
        ];

        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}
