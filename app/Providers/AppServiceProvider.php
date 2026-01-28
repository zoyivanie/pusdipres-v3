<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        $baseUrl = config('app.url');

        if (!empty($baseUrl)) {
        	\URL::forceRootUrl($baseUrl);

		// PAKSA PAGINATION MENGGUNAKAN BASE URL DARI .env
       		Paginator::currentPathResolver(function () use ($baseUrl) {
            		return $baseUrl . '/' . request()->path();
        	});
    	}
        
	if (str_contains($baseUrl, 'https')) {
        	\URL::forceScheme('https');
    	}
    }
}
