<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Etablissement;
use App\Models\Annonce;
use App\Models\Club;
use App\Models\Partenair;
use App\Models\Service;
use Carbon\Carbon;

class AccueilController extends Controller
{

    public function index()
    {
        $etablissement = Etablissement::first();
        $clubs = Club::all(); 
        $partenairs = Partenair::all(); 

        $today = Carbon::today();

        $annonces = Annonce::where(function ($query) use ($today) {
            $query->whereNull('finished')
                ->orWhere('finished', '>=', $today);
        })
        ->latest()
        ->take(10)
        ->get();

        $logo_navbar = $etablissement->logo_navbar ?? null;
        $logo_Dashboard = $etablissement->logo_Dashboard ?? null;
        $image_Accueil = $etablissement->image_Accueil ?? null;
        $adress = $etablissement->adress ?? null;

        return view('Accueil', compact('logo_navbar', 'logo_Dashboard', 'image_Accueil', 'annonces','clubs','partenairs', 'adress'));
    }

    public function AnnonceDetail($id)
    {
        $etablissement = Etablissement::first();

        $logo_navbar = $etablissement->logo_navbar ?? null;
        $logo_Dashboard = $etablissement->logo_Dashboard ?? null;
        $annonce = Annonce::findOrFail($id);
        return view('AnnonceDetail', compact('annonce', 'logo_Dashboard','logo_navbar'));
    }

    public function ClubDetail($id)
    {
        $etablissement = Etablissement::first();

        $logo_navbar = $etablissement->logo_navbar ?? null;
        $logo_Dashboard = $etablissement->logo_Dashboard ?? null;
        $club = Club::findOrFail($id);
        return view('ClubDetail', compact('club', 'logo_Dashboard','logo_navbar'));
    }

    public function PartenairDetail($id)
    {
        $etablissement = Etablissement::first();

        $logo_navbar = $etablissement->logo_navbar ?? null;
        $logo_Dashboard = $etablissement->logo_Dashboard ?? null;
        $partenair = Partenair::findOrFail($id);
        return view('PartenairDetail', compact('partenair', 'logo_Dashboard','logo_navbar'));
    }

public function Apropos()
{
    $etablissement = Etablissement::with('values')->first();

    $logo_navbar = $etablissement->logo_navbar ?? null;
    $logo_Dashboard = $etablissement->logo_Dashboard ?? null;
    $image_Accueil = $etablissement->image_Accueil ?? null;
    $doyen = $etablissement->doyen ?? null;
    $doyen_profile = $etablissement->doyen_profile ?? null;
    $mot_doyen = $etablissement->mot_doyen ?? null;
    $description = $etablissement->description ?? null;
    $mission = $etablissement->mission ?? null;
    $values = $etablissement->values;

    $anneesExperience = null;
    if ($etablissement && $etablissement->dateFondation) {
        $anneesExperience = Carbon::parse($etablissement->dateFondation)->diffInYears(Carbon::now());
    }


    return view('Apropos', compact(
        'logo_navbar',
        'logo_Dashboard',
        'image_Accueil',
        'doyen',
        'doyen_profile',
        'mot_doyen',
        'description',
        'mission',
        'values',
        'anneesExperience',

    ));
}



    public function Contact(){
      

        $etablissement = Etablissement::first();
        $logo_navbar = $etablissement->logo_navbar ?? null;
        $logo_Dashboard = $etablissement->logo_Dashboard ?? null;
        $image_Accueil = $etablissement->image_Accueil ?? null;
        $adress = $etablissement->adress ?? null;
        $telephoneFixe1 = $etablissement->telephoneFixe1 ?? null;
        $telephoneFixe2 = $etablissement->telephoneFixe2 ?? null;
        $email = $etablissement->getAttribute('e-mail') ?? null;
        $site_web = $etablissement->site_web ?? null;

        return view('Contact', compact('logo_navbar', 'logo_Dashboard', 'image_Accueil','adress','email','telephoneFixe1','telephoneFixe2','site_web',));
    }
    public function Services(){
      

        $etablissement = Etablissement::first();
        $services = Service::where('etablissement_id', 1)->get();

        $logo_navbar = $etablissement->logo_navbar ?? null;
        $logo_Dashboard = $etablissement->logo_Dashboard ?? null;
        $image_Accueil = $etablissement->image_Accueil ?? null;
        $nom_etab =  $etablissement->nom ?? null;

       



        return view('Services', compact('logo_navbar', 'logo_Dashboard', 'image_Accueil','nom_etab','services'));
    }

}
