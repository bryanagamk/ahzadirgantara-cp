<?php

namespace App\Http\Middleware;

use App\Models\Config;
use Closure;
use Illuminate\Support\Facades\Cache;

class DefaultConfigurations
{
    public function handle($request, Closure $next)
    {
        // Meta Descriptions
        // Cache::rememberForever('meta.descriptions', function () {
        //     $config = Config::where('key', 'meta.descriptions')->first();
        //     return $config ? $config->value : '';
        // });

        return $next($request);
    }
}
