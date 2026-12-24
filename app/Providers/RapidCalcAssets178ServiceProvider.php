<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Http\Kernel;
use App\Http\Middleware\RapidCalcMinifyHtml178;
final class RapidCalcAssets178ServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $register=static function ($kernel): void {
            $kernel->appendMiddlewareToGroup('web', RapidCalcMinifyHtml178::class);
        };
        $this->app->afterResolving(Kernel::class,$register);
        if ($this->app->resolved(Kernel::class)) $register($this->app->make(Kernel::class));
    }
}
