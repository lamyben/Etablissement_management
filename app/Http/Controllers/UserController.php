<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Models\User;
use App\Models\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Mail\updateEmail;
use Illuminate\Support\Facades\Mail;
use App\Models\Etablissement;
use App\Models\Etudiant;
use App\Models\Professeur;
use App\Models\Module;
use App\Models\Niveau;
use App\Models\Filiere;
use App\Models\Departement;





class UserController extends Controller
{
    public function login()
    {
        $etablissement = Etablissement::first();
    
        $logo_navbar = $etablissement->logo_navbar ?? null;
        $logo_Dashboard = $etablissement->logo_Dashboard ?? null;
    

        return view('login', compact('logo_navbar', 'logo_Dashboard'));
    }


    public function profile()
    {
        $user = Auth::user(); // Récupérer l'utilisateur connecté
        return view('profile', compact('user'));
    }

    public function dash()
        {
            $etablissementId = auth()->user()->etablissement_id;

            // 1. Nombre de départements liés à l’établissement
            $nombreDepartements = Departement::where('etablissement_id', $etablissementId)->count();

            // 2. Nombre total de filières dans l’établissement
            $nombreFilieres = Filiere::whereHas('departement', function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })->count();

            // 3. Nombre total de professeurs (via modules liés à filières de l’établissement)
            $nombreProfesseurs = Professeur::whereHas('modules', function ($query) use ($etablissementId) {
                $query->whereHas('filiere.departement', function ($subQuery) use ($etablissementId) {
                    $subQuery->where('etablissement_id', $etablissementId);
                });
            })->distinct()->count('id');

            // 4. Nombre total d'étudiants de l’établissement
            $nombreEtudiants = Etudiant::whereHas('filiere.departement', function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })->count();

            // 5. Données du graphique : étudiants par département
            $departements = Departement::where('etablissement_id', $etablissementId)->get();
            $departementsLabels = [];
            $etudiantsParDepartement = [];

            foreach ($departements as $departement) {
                $departementsLabels[] = $departement->nom; // ou intitule selon ton champ

                $etudiantsCount = Etudiant::whereHas('filiere', function ($query) use ($departement) {
                    $query->where('departement_id', $departement->id);
                })->count();

                $etudiantsParDepartement[] = $etudiantsCount;
            }

            return view('admin-etab.dashboard', [
                'nombreDepartements' => $nombreDepartements,
                'nombreFilieres' => $nombreFilieres,
                'nombreProfesseurs' => $nombreProfesseurs,
                'nombreEtudiants' => $nombreEtudiants,
                'departementsLabels' => $departementsLabels,
                'etudiantsParDepartement' => $etudiantsParDepartement,
            ]);
        }

    public function dashDepart()
    {
        $responsable = auth()->user()->responsable;
        $responsableID = $responsable->id; 

        // Trouver le département dont il est responsable
        $departement = Departement::where('responsable_id', $responsableID)->firstOrFail();
        $departementId = $departement->id;

        // 1. Récupérer les filières du département
        $filieres = Filiere::where('departement_id', $departementId)->get();
        $nombreFilieres = $filieres->count();
        $filiereIds = $filieres->pluck('id');

        // 2. Nombre total de modules
        $nombreModules = Module::whereIn('filiere_id', $filiereIds)->count();

        // 3. Nombre total de professeurs (via les modules)
        $professeurIds = Module::whereIn('filiere_id', $filiereIds)
            ->pluck('professeur_id')
            ->unique()
            ->filter();
        $nombreProfesseurs = $professeurIds->count();

        // 4. Nombre total d'étudiants
        $nombreEtudiants = Etudiant::whereIn('filiere_id', $filiereIds)->count();

        // 5. Graphique : nombre d'étudiants par filière
        $labels = [];
        $etudiantsParFiliere = [];

        foreach ($filieres as $filiere) {
            $labels[] = $filiere->nom;
            $etudiantsParFiliere[] = $filiere->etudiants()->count();
        }

        return view('responsable-depart.dashboard', compact(
            'nombreFilieres',
            'nombreModules',
            'nombreProfesseurs',
            'nombreEtudiants',
            'labels',
            'etudiantsParFiliere'
        ));
    }

  
    public function dashFiliere()
{
 
    $responsable = auth()->user()->responsable;
    $responsableID = $responsable->id; 
  

    $filiere = Filiere::where('responsable_id', $responsableID)->first();

    if (!$filiere) {
        abort(404, 'Filière non trouvée pour ce responsable.');
    }

    $filiereId = $filiere->id;

    // Niveaux de cette filière
    $nombreNiveaux = Niveau::where('filiere_id', $filiereId)->count();

    // Modules de cette filière
    $totalModules = Module::where('filiere_id', $filiereId)->count();

    // Profs de cette filière
 

     $nombreProfs= Professeur::whereIn('id', function ($query) use ($filiereId) {
        $query->select('professeur_id')
            ->from('modules')
            ->where('filiere_id', $filiereId);
    })->distinct()->count();


    // Étudiants de cette filière
    $nombreEtudiants = Etudiant::where('filiere_id', $filiereId)->count();

    // Graphe : nombre d'étudiants par niveau
    $niveaux = Niveau::where('filiere_id', $filiereId)->get();
    $labels = [];
    $dataEtudiants = [];

    foreach ($niveaux as $niveau) {
        $labels[] = $niveau->libelle ?? 'Niveau ' . $niveau->id;
        $dataEtudiants[] = Etudiant::where('niveau_id', $niveau->id)->count();
    }

    return view('responsable-filiere.dashboard', [
        'nombreNiveaux' => $nombreNiveaux,
        'totalModules' => $totalModules,
        'nombreProfs' => $nombreProfs,
        'nombreEtudiants' => $nombreEtudiants,
        'labels' => $labels,
        'dataEtudiants' => $dataEtudiants,
    ]);
}

 public function dashEtudiant()
{
    // Exemple de récupération des données
    $etudiant = auth()->user()->etudiant;
    $niveauId = $etudiant->niveau_id;

    $modules = Module::where('niveau_id', $niveauId)->get();
    $labels = [];
    $notesNormale = [];
    $notesRattrapage = [];

    foreach ($modules as $module) {
        $labels[] = $module->intitule;

        $noteNormale = $module->notes()
            ->where('etudiant_id', $etudiant->id)
            ->where('session', 'normale')
            ->value('note');

        $noteRattrapage = $module->notes()
            ->where('etudiant_id', $etudiant->id)
            ->where('session', 'rattrapage')
            ->value('note');

        $notesNormale[] = $noteNormale ?? 0;
        $notesRattrapage[] = $noteRattrapage ?? 0;
    }

    return view('Etudiant.dashboard', [
        'nombreNiveaux' => Niveau::count(),
        'modulesValides' => 5, // exemple
        'modulesNonValides' => 2, // exemple
        'totalModules' => $modules->count(),
        'labels' => $labels,
        'notesNormale' => $notesNormale,
        'notesRattrapage' => $notesRattrapage,
    ]);
}





    public function cnx(Request $request)
    {
        // Validation des données
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Tentative d'authentification
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user();
    
            // Redirection selon le rôle
            if ($user->role_id == 4) {
                return redirect()->route('responsable-depart.dashboard');
            } elseif ($user->role_id == 5) {
                return redirect()->route('responsable-filiere.dashboard'); 
            }
            elseif ($user->role_id == 2) {
                return redirect()->route('professeur.dashboard'); 
            }
            elseif ($user->role_id == 3) {
                return redirect()->route('Etudiant.dashboard'); 
            }
             else {
                return redirect()->route('dash');
            }
        }

        // Échec de connexion
        return redirect()->back()->with(['login_error' => 'Email ou mot de passe incorrect.']);
    }

    


    public function update(ProfileRequest $request, string $id)
    {


        // return Auth::id();
        $user = User::whereId($id)->first();

        // verifier du mot de passe actuel 
        if ($request->filled('oldpassword')) {
            if (!Hash::check($request->oldpassword, $user->password)) {
                return back()->with(['error' => 'Le mot de passe actuel est incorrect.']);
            }

            //nouveau mot depasse
            $user->password = Hash::make($request->new_password);
        }


        $user->update($request->all());
        $this->sendEmail($user->email);
        // $this->sendEmail('lamyabenharara@gmail.com');


        // Redirection avec message de succès
        return back()->with('success', 'Profil mis à jour avec succès et email envoyé !');

    }

    /*fonction de mail*/

    private function sendEmail($email)
    {
      

        $details = [
           'title' => 'Mise à jour du profil',
            'message' => 'Votre profil a été mis à jour avec succès.thala'
        ];

        Mail::to($email)->send(new updateEmail($details));

        // return 'E-mail envoyé avec succès !';
        return 1;

    }

    public function test()
    {

        return view('test');
    }

   
    public function store(Request $request)
    {
                
        // dd($request->all(
        $request['role_id'] = 4;

        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'required|string|max:10',
            'password' => 'required|string|min:6',
            'role_id' => 'required',
            'etablissement_id' => 'required',
            'DateFct' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'role_id' => $request->role_id,
            'etablissement_id' => $request->etablissement_id,
            'password' => Hash::make($request->password),
        ]);

        $responsable = Responsable::create([
            'user_id' => $user->id, 
            'DateFct' => $request->DateFct,
        ]);
 
        $option='<option value="'.$responsable->id.'" selected>'.$user->nom.' '.$user->prenom.'</option>';
        return response()->json([
            'success' => 'Mis à jour avec succès !',
            'option' => $option
        ], 200);
            // Redirection avec message de succès
            // session()->flash('success', 'Filiere mis à jour avec succès.');

            // return redirect()->route('responsable-depart.filieres.index');

    }



    /*list de utilsateurs*/
    public function UserList()
        {
            $users = User::all(); 
            return view('admin-etab\AjouterDepartement', compact('users')); 
        }

}
