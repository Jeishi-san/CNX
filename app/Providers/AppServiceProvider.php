<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Fortify;
use App\Actions\Fortify\CreateNewUser;
use App\Models\ITPersonnel;


class AppServiceProvider extends ServiceProvider
{
   
    public function register(): void
    {
        //
    }
    
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);

        // Register other Fortify actions or features as needed
        // For example, you can register login, password reset, etc.
        // Fortify::loginUsing(...);
        // Fortify::resetPasswordsUsing(...);
        
        // You can also register custom views or routes if necessary
        // Fortify::viewPrefix('auth.');
        // Fortify::routes();   
    }
}
