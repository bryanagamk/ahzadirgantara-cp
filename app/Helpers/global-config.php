<?php

use Illuminate\Support\Facades\Cache;
use App\Models\Config;

if (!function_exists('globalConfig')) {
    function globalConfig($config)
    {
        return Cache::rememberForever($config, function () use ($config) {
            return Config::where('key', $config)->first()->value;
        });
    }
}