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
        DB::table('role')->insert([
            ['id' => 1, 'name' => 'ADMIN', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'PAK RT', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'STAFF', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'WARGA', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
