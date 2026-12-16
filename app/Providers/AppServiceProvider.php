<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\DokumenGuru;
use App\Models\Berita;
use App\Models\Galeri;
use App\Policies\DokumenGuruPolicy;
use App\Policies\BeritaPolicy;
use App\Policies\GaleriPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        DokumenGuru::class => DokumenGuruPolicy::class,
        Berita::class => BeritaPolicy::class,
        Galeri::class => GaleriPolicy::class,
    ];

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
        // Register policies
        foreach ($this->policies as $model => $policy) {
            Gate::policy($model, $policy);
        }
    }
}
