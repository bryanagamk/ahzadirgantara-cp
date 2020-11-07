<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use App\Models\Config;
use Illuminate\Database\Seeder;

class ConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Application Name
        Config::create([
            'guid_config' => Str::uuid(),
            'key' => 'app.name',
            'value' => config('app.name')
        ]);
    }
}
