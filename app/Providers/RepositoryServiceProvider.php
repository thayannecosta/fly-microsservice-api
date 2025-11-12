<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\TripsRepositoryInterface;
use App\Repositories\Eloquent\TripsRepository;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Eloquent\UserRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(TripsRepositoryInterface::class,
        TripsRepository::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
    }
    public function boot()
    {
        //
    }
}

