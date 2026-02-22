<?php

declare(strict_types=1);

namespace SharpAPI\ContentDetectAddress;

use Illuminate\Support\ServiceProvider;

/**
 * @api
 */
class ContentDetectAddressProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/sharpapi-content-detect-address.php' => config_path('sharpapi-content-detect-address.php'),
            ], 'sharpapi-content-detect-address');
        }
    }

    /**
     * Register the application services.
     */
    public function register(): void
    {
        // Merge the package configuration with the app configuration.
        $this->mergeConfigFrom(
            __DIR__.'/../config/sharpapi-content-detect-address.php', 'sharpapi-content-detect-address'
        );
    }
}
