<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;

class ViewServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Partage à la vue de la navbar
        View::composer('Etudiant.layouts.navbar', function ($view) {
          if (Auth::check() && Auth::user()->role_id === 3)  {
                $etudiant = Auth::user()->etudiant;

                $view->with([
                    'image_profile' => $etudiant->image_profile,
                    'nom' => Auth::user()->nom,
                    'prenom' => Auth::user()->prenom,
                ]);
            }
        });
    }

    public function register()
    {
        //
    }
}

