<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'), // hashed password
            'role' => 'admin',
            'mobile_no' => '1234567890',
            'designation' => 'Administrator',
            'entry_date' => now(),
            'update_date' => now(),
            'entry_by' => 0,   // temporary 0, will update next
            'update_by' => 0
        ]);

        $adminId = DB::getPdo()->lastInsertId();

        // Update entry_by and update_by to point to itself
        DB::table('users')->where('id', $adminId)->update([
            'entry_by' => $adminId,
            'update_by' => $adminId
        ]);
    }
}
