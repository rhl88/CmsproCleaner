<?php

namespace App\Apps\CmsproCleaner;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class ServiceProvider extends BaseServiceProvider
{
    public function register(): void
    {
        // 无配置、无单例需要注册
    }

    public function boot(): void
    {
        $this->registerRoutes();
        $this->loadViews();
    }

    protected function registerRoutes(): void
    {
        Route::prefix('admin/cmspro/cleaner')
            ->middleware(['web', 'auth:admin'])
            ->group(base_path('app/Apps/CmsproCleaner/Routes/web.php'));
    }

    protected function loadViews(): void
    {
        $this->loadViewsFrom(
            base_path('app/Apps/CmsproCleaner/Views'),
            'cmspro.cleaner'
        );
    }
}
