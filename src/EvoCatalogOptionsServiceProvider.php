<?php

namespace EvolutionCMS\EvoCatalogOptions;

use EvolutionCMS\ServiceProvider;
use Illuminate\Support\Facades\Route;

class EvoCatalogOptionsServiceProvider extends ServiceProvider
{
    protected $namespace = 'evocatalogoptions';

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
       
    }

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        $this->mergeConfigFromCustom(
            EVO_CORE_PATH . 'custom/evo-catalog-options/configs/default.php', 'evo-catalog'
        );
        
        $this->mergeConfigFromCustom(
            __DIR__ . '/Configs/default.php', 'evo-catalog'
        );
       

    }

    protected function mergeConfigFromCustom($path, $key)
    {
        if(is_file($path)) {
            $this->mergeConfigFrom($path, $key);
        }
        return $this;
    }
}