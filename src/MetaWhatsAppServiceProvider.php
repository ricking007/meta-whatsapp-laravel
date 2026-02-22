<?php

namespace AdvHub\MetaWhatsApp;

use Illuminate\Support\ServiceProvider;

class MetaWhatsAppServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/meta-whatsapp.php', 'meta-whatsapp');

        $this->app->singleton(MetaWhatsAppClient::class, function () {
            return new MetaWhatsAppClient();
        });

        $this->app->alias(MetaWhatsAppClient::class, 'meta-whatsapp');
    }

    public function boot()
    {
        $this->publishes([
            __DIR__ . '/../config/meta-whatsapp.php' => config_path('meta-whatsapp.php'),
        ], 'meta-whatsapp-config');
    }
}
