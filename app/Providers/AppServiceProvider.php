<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Models\Niveau;
use App\Models\Filiere;
use App\Models\User;
use App\Models\Responsable;
use Illuminate\Filesystem\Filesystem;





use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // $this->app->singleton('files', function () {
        //     return new Filesystem;
        // });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        View::composer('Etudiant.*', function ($view) {
            $etudiant = Auth::user()->etudiant;
            $etudiant = auth()->user()?->etudiant;

            $niveau_id = $etudiant?->niveau_id;

            $filiere_id = Niveau::find($niveau_id)?->filiere_id;

            $responsable_id = Filiere::find($filiere_id)?->responsable_id;
            $user = User::find(Responsable::find($responsable_id)?->user_id);
            $nom_responsable =  $user->nom . ' ' . $user->prenom;

            $notifications = [];
            if ($etudiant && $etudiant->niveau_id) {
                $notifications = Notification::where('niveau_id', $etudiant->niveau_id)
                    ->where(function ($query) {
                        $query->whereNull('date_fin')
                            ->orWhere('date_fin', '>=', now());
                    })
                    ->orderBy('created_at', 'desc')
                    ->take(6)
                    ->get();
            }

            $view->with([
                'etudiant_notifications' => $notifications,
                'nom_responsable' => $nom_responsable,
            ]);
        });
    }
}
