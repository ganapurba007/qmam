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
            ],
            [
                'name' => 'Cashier Role',
                'role_name' => 'cashier',
            ],
            [
                'name' => 'Chef Role',
                'role_name' => 'chef',
            ],
            [
                'name' => 'Waiter Role',
                'role_name' => 'customer',
            ]
        ];
        DB::table('roles')->insert($roles);
    }
}
