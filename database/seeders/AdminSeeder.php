<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Admin::create([
            'guid_admin' => Str::uuid(),
            'nama' => 'Administrator',
            'email' => 'admin@ahzadirgantara.com',
            'password' => Hash::make('admin'),
        ]);
    }
}
