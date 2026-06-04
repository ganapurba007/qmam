<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'cat_name' => 'Appetizer',
                'description' => 'Appetizer Category',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cat_name' => 'Main Course',
                'description' => 'Main Course Category',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cat_name' => 'Dessert',
                'description' => 'Dessert Category',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'cat_name' => 'Drinks',
                'description' => 'Drinks Category',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];
        DB::table('categories')->insert($categories);
    }
}
