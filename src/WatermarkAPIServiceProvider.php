<?php

namespace Yebto\WatermarkAPI;

use Illuminate\Support\ServiceProvider;

class WatermarkAPIServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/yebto-watermark.php', 'yebto-watermark');

        $this->app->singleton('yebto-watermark', function () {
            return new WatermarkAPI(config('yebto-watermark'));
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/yebto-watermark.php' => config_path('yebto-watermark.php'),
        ], 'yebto-watermark-config');
    }
}
