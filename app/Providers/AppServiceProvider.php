<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Model::shouldBeStrict(! $this->app->isProduction());
        Paginator::defaultView('halaman');
        Blade::directive('rupiah', fn (string $nilai) => "<?php echo 'Rp'.number_format((int) ($nilai), 0, ',', '.'); ?>");
    }
}
