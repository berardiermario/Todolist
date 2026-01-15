<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Policies\TodolistPolicy;
use App\Models\Todolist;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Enregistre les policies
     */
    protected $policies = [
        Todolist::class => TodolistPolicy::class,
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
        //
    }
}
