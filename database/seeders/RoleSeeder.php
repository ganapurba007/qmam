<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin Role',
                'role_name' => 'admin',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Cashier Role',
                'role_name' => 'cashier',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Chef Role',
                'role_name' => 'chef',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Customer Role',
                'role_name' => 'customer',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];
        DB::table('roles')->insert($roles);
    }
}
