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
                'description' => 'Appetizer Category'
            ],
            [
                'cat_name' => 'Main Course',
                'description' => 'Main Course Category'
            ],
            [
                'cat_name' => 'Dessert',
                'description' => 'Dessert Category'
            ],
            [
                'cat_name' => 'Drinks',
                'description' => 'Drinks Category'
            ]
        ];
        DB::table('categories')->insert($categories);
    }
}
