<?php

namespace Marshmallow\NovaTotalsFooter;

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Nova\Events\ServingNova;
use Laravel\Nova\Fields\Field;
use Laravel\Nova\Http\Middleware\Authenticate as NovaAuthenticate;
use Laravel\Nova\Http\Middleware\Authorize as NovaAuthorize;
use Laravel\Nova\Nova;
use Marshmallow\NovaTotalsFooter\Http\Middleware\Authorize;

class ToolServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->app->booted(function () {
            $this->routes();
        });

        Nova::serving(function (ServingNova $event) {
            Nova::mix('nova-totals-footer', __DIR__.'/../dist/mix-manifest.json');
            Field::macro('calculate', function (string $method, string $title, string $postfix = '', string $prefix = '', string $align = 'right', string $titleAlign = 'right', bool $hideTitle = false, ?int $decimals = null) {
                /** @var Field $field */
                $field = $this;

                return $field->withMeta([
                    'calculate_method' => $method,
                    'title' => $title,
                    'postfix' => $postfix,
                    'prefix' => $prefix,
                    'totalsAlignment' => $align,
                    'totalsTitleAlignment' => $titleAlign,
                    'totalsHideTitle' => $hideTitle,
                    'decimals' => $decimals,
                ]);
            });
        });
    }

    /**
     * Register the tool's routes.
     */
    protected function routes(): void
    {
        /** @var Application $app */
        $app = $this->app;
        if ($app->routesAreCached()) {
            return;
        }

        // The routes required a login but did not check the `viewNova` gate.
        $middleware = ['nova', NovaAuthenticate::class, NovaAuthorize::class, Authorize::class];

        Nova::router($middleware, 'nova-totals-footer')
            ->group(__DIR__.'/../routes/inertia.php');

        Route::middleware($middleware)
            ->prefix('nova-vendor/nova-totals-footer')
            ->group(__DIR__.'/../routes/api.php');
    }
}
