<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Categorie;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Cookie;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(MistralService::class);
        $this->app->singleton(ContextService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::share('categories', Categorie::all());

        View::composer('*', function($view){
            $panierCookie = json_decode(Cookie::get('panier', '[]'), true) ?? [];
            $nombreArticles = 0;
            foreach($panierCookie as $article){
                $nombreArticles += $article['quantite'];
            }
            $view->with('nombreArticles', $nombreArticles);
        });
    }
}
