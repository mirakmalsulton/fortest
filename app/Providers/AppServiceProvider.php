<?php

namespace App\Providers;

use App\Src\Repositories\AccountRepository;
use App\Src\Repositories\TransferRepository;
use App\Src\Services\AccountService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Log\Logger;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(AccountService::class, function (Application $app) {
            return new AccountService(
                config('custom.SYSTEM_ACCOUNT'),
                $app->make(AccountRepository::class),
                $app->make(TransferRepository::class),
                $app->make(Logger::class),
            );
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
