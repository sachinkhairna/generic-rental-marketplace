<?php

namespace App\Providers;

use App\Services\RelatedProductService;
use App\Services\StorefrontCacheService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        StorefrontCacheService::registerInvalidationHooks();

        View::composer('customer.partials.related-products', function ($view) {
            $resolved = app(RelatedProductService::class)->resolveForView($view->getData(), request());
            $view->with('relatedProducts', $resolved['products']);
            if (empty($view->getData()['relatedSubtitle'])) {
                $view->with('relatedSubtitle', $resolved['subtitle']);
            }
        });

        View::composer('layouts.customer', function ($view) {
            if (request()->hasSession() && !session()->has('math_num1')) {
                session(['math_num1' => rand(1, 9), 'math_num2' => rand(1, 9)]);
            }
            $cache = app(StorefrontCacheService::class);
            $view->with('navCategories', $cache->getNavCategories());
            $view->with('navModalCategories', $cache->getNavCategories());
        });
    }
}
