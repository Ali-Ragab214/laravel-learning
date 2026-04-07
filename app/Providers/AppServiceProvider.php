<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use ReturnTypeWillChange;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //when the project booted load the logic which written here
        // Gate::define('admin',function(User $user) //this gate is called admin
        // {
        //          return $user->role === 'admin'; //this return boolean
        //      //if he is admin it will work
        // } );



    }
}
