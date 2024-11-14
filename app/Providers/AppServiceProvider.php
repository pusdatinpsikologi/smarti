<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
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
        Model::shouldBeStrict();

        Blade::directive('currency', function ($expression) {
            return "<?php echo 'Rp' . number_format($expression); ?>";
        });

        Collection::macro('customPaginate', function ($items, $offset, $perPage = 5) {
            return new LengthAwarePaginator($items->forPage($offset, $perPage), $items->count(), $perPage, $offset, [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => request()->query(),
            ]);
        });
    }
}
