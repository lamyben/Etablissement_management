<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule;
use App\Models\Inscription;
use App\Models\Etudiant;
use App\Models\Module;
use App\Models\Notification;
use App\Models\ElementModule;
use App\Models\User;
use App\Models\Responsable;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Emploi;
use App\Models\Examen;
use App\Models\Note;
// use PDF;
use Barryvdh\DomPDF\Facade\Pdf;



 
use App\Imports\EtudiantImport;
use Maatwebsite\Excel\Facades\Excel;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {

        $etudiants = Etudiant::where('niveau_id', $id)->get();

        $niveau = $id;

        return view('responsable-filiere.etudiants.index', compact('etudiants', 'niveau'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(Niveau $niveau)
    {
        
        return view('responsable-filiere.etudiants.create', compact('niveau'));
    }

    /**
     * Store a newly created resource in storage.
     */
//     public function store(Request $request)
//     {
//         // dd($request->all());
//         $request->validate([
//             'nom' => 'required|string|max:255',
//             'prenom' => 'required|string|max:255',
//             'email' => 'required|email|unique:users,email',
//             'telephone' => 'required|string|max:20',
//             'nomArab' => 'required|string|max:255',
//             'prenomArab' => 'required|string|max:255',
//             'dateNaissance' => 'required|date',
//             'villeNaissanceArb' => 'required|string|max:255',
//             'villeNaissanceFR' => 'required|string|max:255',
//             'cni' => 'required|string|max:20',
//             'codeMassar' => 'required|string|max:10',
//             'adress' => 'required|string|max:255',
//             'paysArab' => 'required|string|max:255',
//             'paysFr' => 'required|string|max:255',
//             'handicap' => 'sometimes|boolean',
//             'sexe' => 'required|string|max:10',
//             'bac' => 'required|file|mimes:pdf,jpg,png|max:2048',
//             'bac_2' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
//             'bac_3' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
//             'image_profile' => 'nullable|file|mimes:jpg,png|max:2048',
//             'password' => 'required|string|min:6'
//         ]);

//         $responsable = Responsable::where('user_id', Auth::id())->first();
//         $filiere = Filiere::where('responsable_id', $responsable->id)->first();
//         $niveau = Niveau::where('filiere_id', $filiere->id)->first();

//         $bacPath = $request->file('bac') ? $request->file('bac')->store('documents/bac', 'public') : null;
//         $bac2Path = $request->file('bac_2') ? $request->file('bac_2')->store('documents/bac_2', 'public') : null;
//         $bac3Path = $request->file('bac_3') ? $request->file('bac_3')->store('documents/bac_3', 'public') : null;
//         $imageProfilePath = $request->file('image_profile') ? $request->file('image_profile')->store('profiles', 'public') : null;


//         if (!$responsable || !$filiere || !$niveau) {
//             return back()->withErrors(['msg' => 'Responsable, Filière ou Niveau non trouvé.']);
//         }


//         $user = User::create([
//             'nom' => $request->nom,
//             'prenom' => $request->prenom,
//             'email' => $request->email,
//             'telephone' => $request->telephone,
//             'role_id' => 3,
//             'etablissement_id' => Auth::user()->etablissement_id,
//             'password' => Hash::make($request->password),
//         ]);

//         $etudiant = Etudiant::create([
//             'nomArab' => $request->nomArab,
//             'prenomArab' => $request->prenomArab,
//             'dateNaissance' => $request->dateNaissance,
//             'villeNaissanceArb' => $request->villeNaissanceArb,
//             'villeNaissanceFR' => $request->villeNaissanceFR,
//             'cni' => $request->cni,
//             'codeMassar' => $request->codeMassar,
//             'adress' => $request->adress,
//             'paysArab' => $request->paysArab,
//             'paysFr' => $request->paysFr,
//             'handicap' => $request->has('handicap'),
//             'sexe' => $request->sexe,
//             'bac' => $bacPath,
//             'bac_2' => $bac2Path,
//             'bac_3' => $bac3Path,
//             'image_profile' => $imageProfilePath,
//             'user_id' => $user->id,
//             'niveau_id' => $request->niveauId,
//             'filiere_id' => $request->filiereId,
//         ]);

//         Inscription::create([
//             'date' => now(),
//             'etudiant_id' => $etudiant->id,
//             'niveau_id' => $niveau->id,
//             'filiere_id' => $filiere->id,
//         ]);

//         return redirect()->route('responsable-filiere.etudiants.index', ['niveau_id' => $niveau->id])
//             ->with('success', 'L’étudiant a été ajouté avec succès.');
//     }

//     public function update(Request $request, $id)
// {
//     $etudiant = Etudiant::findOrFail($id);
//     $user = $etudiant->user;

//     $request->validate([
//         'nom' => 'required|string|max:255',
//         'prenom' => 'required|string|max:255',
//         'email' => 'required|email|unique:users,email,' . $user->id,
//         'telephone' => 'required|string|max:20',
//         'nomArab' => 'required|string|max:255',
//         'prenomArab' => 'required|string|max:255',
//         'dateNaissance' => 'required|date',
//         'villeNaissanceArb' => 'required|string|max:255',
//         'villeNaissanceFR' => 'required|string|max:255',
//         'cni' => 'required|string|max:20',
//         'codeMassar' => 'required|string|max:10',
//         'adress' => 'required|string|max:255',
//         'paysArab' => 'required|string|max:255',
//         'paysFr' => 'required|string|max:255',
//         'handicap' => 'sometimes|boolean',
//         'sexe' => 'required|string|max:10',
//         'bac' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
//         'bac_2' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
//         'bac_3' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
//         'image_profile' => 'nullable|file|mimes:jpg,png|max:2048',
//         'password' => 'nullable|string|min:6',
//     ]);


//     // Mise à jour de l'utilisateur lié
//     $user->update([
//         'nom' => $request->nom,
//         'prenom' => $request->prenom,
//         'email' => $request->email,
//         'telephone' => $request->telephone,
//         'password' => $request->filled('password') ? Hash::make($request->password) : $user->password,
//     ]);

//     // Upload conditionnel
//     if ($request->hasFile('bac')) {
//         $etudiant->bac = $request->file('bac')->store('documents/bac', 'public');
//     }
//     if ($request->hasFile('bac_2')) {
//         $etudiant->bac_2 = $request->file('bac_2')->store('documents/bac_2', 'public');
//     }
//     if ($request->hasFile('bac_3')) {
//         $etudiant->bac_3 = $request->file('bac_3')->store('documents/bac_3', 'public');
//     }
//     if ($request->hasFile('image_profile')) {
//         $etudiant->image_profile = $request->file('image_profile')->store('profiles', 'public');
//     }


//     // Mise à jour de l'étudiant
//     $etudiant->update([
//         'nomArab' => $request->nomArab,
//         'prenomArab' => $request->prenomArab,
//         'dateNaissance' => $request->dateNaissance,
//         'villeNaissanceArb' => $request->villeNaissanceArb,
//         'villeNaissanceFR' => $request->villeNaissanceFR,
//         'cni' => $request->cni,
//         'codeMassar' => $request->codeMassar,
//         'adress' => $request->adress,
//         'paysArab' => $request->paysArab,
//         'paysFr' => $request->paysFr,
//         'handicap' => $request->has('handicap'),
//         'sexe' => $request->sexe,
//         'niveau_id' => $request->niveauId,
//         'filiere_id' => $request->filiereId,
//     ]);

//     return redirect()->route('responsable-filiere.etudiants.index', ['niveau_id' => $etudiant->niveau_id])
//         ->with('success', 'L’étudiant a été mis à jour avec succès.');
// }


public function storeOrUpdate(Request $request, $id = null)
{
    $disablePassword = false;

    if ($id) {
        $etudiant = Etudiant::findOrFail($id);
    } else {
        $etudiant = Etudiant::where('cni', $request->cni)->first();

        if ($etudiant) {
            $disablePassword = true;
        } else {
            $etudiant = new Etudiant();
        }
    }

    $validated = $request->validate([
        'cni' => [
            'required', 'string', 'max:20',
            Rule::unique('etudiants', 'cni')->ignore($etudiant->id),
        ],
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'prenomArab' => 'required|string|max:255',
        'nomArab' => 'required|string|max:255',
        'villeNaissanceFR' => 'required|string|max:255',
        'villeNaissanceArb' => 'required|string|max:255',
        'paysArab' => 'required|string|max:255',
        'paysFr' => 'required|string|max:255',
        'dateNaissance' => 'required|date',
        'codeMassar' => 'required|string|max:50',
        'email' => 'required|email|max:255',
        'telephone' => 'required|string|max:20',
        'adress' => 'required|string|max:255',
        'sexe' => 'required|in:Homme,Femme',
        'handicap' => 'nullable|boolean',
        'password' => [$etudiant->exists ? 'nullable' : 'required', 'min:6'],
        'bac' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'bac_2' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'bac_3' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        'image_profile' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        'niveau_id' => 'required|exists:niveaux,id',
        'filiere_id' => 'required|exists:filieres,id', 

    ]);

    $user = $etudiant->user_id ? User::find($etudiant->user_id) : new User();


    $emailChanged = $request->email !== $user->email;
    $telephoneChanged = $request->telephone !== $user->telephone;
    
    // Si l'email ou le téléphone ont changé, vérifier si ils sont déjà utilisés
    if ($emailChanged) {
        if (User::where('email', $request->email)->where('id', '!=', $user->id)->exists()) {
            return back()->withErrors(['email' => 'Cet email est déjà utilisé.'])->withInput()
            ->with('error', 'Cet email de téléphone est déjà utilisé.'); 

        }
    }
    
    if ($telephoneChanged) {
        if (User::where('telephone', $request->telephone)->where('id', '!=', $user->id)->exists()) {
            return back()
            ->withErrors(['telephone' => 'Ce numéro de téléphone est déjà utilisé.'])
            ->withInput()
            ->with('error', 'Ce numéro de téléphone est déjà utilisé.');        }
    }
    
    // Si l'email ou le téléphone ont changé et qu'ils sont libres, ou s'ils n'ont pas changé, on procède à la mise à jour
    $user->nom = $request->nom;
    $user->prenom = $request->prenom;
    $user->email = $request->email;
    $user->telephone = $request->telephone;
    $user->role_id = 3;
    $user->etablissement_id = 1;

    
    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }
    
    $user->save();
    
    // Lier l'utilisateur à l'étudiant
    $etudiant->user_id = $user->id;
    
    // Mise à jour des données étudiant sans toucher à email, téléphone et mot de passe
    $etudiant->fill(collect($validated)->except(['telephone', 'email', 'password'])->toArray());

    $etudiant->niveau_id = $request->niveau_id;
    $etudiant->filiere_id = $request->filiere_id;


    // Gestion des fichiers
    foreach (['bac', 'bac_2', 'bac_3', 'image_profile'] as $field) {
     
        
        if ($request->hasFile($field)) {
            $file = $request->file($field);
            $fileName = time() . '_' . $field . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('dashboard/uploads'), $fileName);
            $etudiant->$field = 'dashboard/uploads/' . $fileName;
        }
    }
    

    $etudiant->save();

    return redirect()->route('responsable-filiere.etudiants.index', ['niveau_id' => $etudiant->niveau_id])
    ->with('success', $etudiant->wasRecentlyCreated ? 'Étudiant ajouté avec succès.' : 'Étudiant mis à jour avec succès.');

}

    
    



    public function import(Request $request)
    {
       
        // return $request->all();
        // $request->validate([
        //     'file' => 'required'
        // ]);

        $fileName = $request->file;
        $filePath = storage_path('tmp/uploads/') . $fileName;

        if (!File::exists($filePath)) {
            return back()->with('error', 'Fichier non trouvé dans le dossier temporaire.');
        }
 
        $extraData = [
           'niveau_id' => $request->niveauId,
           'filiere_id' => $request->filiereId,
            'etablissement_id' => $request->etablissementId,
        ];



        Excel::import(new EtudiantImport($extraData), $filePath);

        return back()->with('success', 'Les données ont été importées avec succès !');
    }

    public function checkCni(Request $request)
    {
        $cni = $request->query('cni');
        $etudiant = Etudiant::with('user')->where('cni', $cni)->first();
    
        if ($etudiant) {
            return response()->json([
                'exists' => true,
                'etudiant' => [
                    'nom' => $etudiant->user->nom ?? '',
                    'prenom' => $etudiant->user->prenom ?? '',
                    'email' => $etudiant->user->email ?? '',
                    'telephone' => $etudiant->user->telephone ?? '',
                    'nomArab' => $etudiant->nomArab,
                    'prenomArab' => $etudiant->prenomArab,
                    'dateNaissance' => $etudiant->dateNaissance,
                    'villeNaissanceArb' => $etudiant->villeNaissanceArb,
                    'villeNaissanceFR' => $etudiant->villeNaissanceFR,
                    'codeMassar' => $etudiant->codeMassar,
                    'adress' => $etudiant->adress,
                    'paysArab' => $etudiant->paysArab,
                    'paysFr' => $etudiant->paysFr,
                    'handicap' => $etudiant->handicap,
                    'sexe' => $etudiant->sexe,
                ]
            ]);
        }
    
        return response()->json(['exists' => false]);
    }
    


    /**
     * Display the specified resource.
     */
    public function details($id)
    {
        $etudiant = Etudiant::with('niveau.filiere')->findOrFail($id);
        return view('responsable-filiere.etudiants.details', compact('etudiant'));
    }  
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
   
        $etudiant = Etudiant::with('niveau.filiere')->findOrFail($id);
        $user=User::where('id', $etudiant->user_id)->first();
    
        return view('responsable-filiere.etudiants.edit', compact('etudiant','user'));
  
      }

    /**
     * Update the specified resource in storage.
     */

 

public function update(Request $request, $id)
{
    // Validation des données
    $request->validate([
        'cni' => 'required|string|max:20',
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email',
        'telephone' => 'required|string',
        'password' => 'nullable|string|min:6',
        'codeMassar' => 'required|string',
        'dateNaissance' => 'required|date',
        'villeNaissanceFR' => 'required|string',
        'villeNaissanceArb' => 'required|string',
        'paysArab' => 'required|string',
        'paysFr' => 'required|string',
        'nomArab' => 'required|string',
        'prenomArab' => 'required|string',
        'adress' => 'required|string',
        'sexe' => 'required|in:Homme,Femme',
        'bac' => 'nullable|file|mimes:pdf,jpg,png',
        'bac_2' => 'nullable|file|mimes:pdf,jpg,png',
        'bac_3' => 'nullable|file|mimes:pdf,jpg,png',
        'image_profile' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Récupérer l'étudiant et l'utilisateur lié
    $etudiant = Etudiant::findOrFail($id);
    $user = $etudiant->user;

    // Mise à jour des infos utilisateur
    $user->nom = $request->nom;
    $user->prenom = $request->prenom;
    $user->email = $request->email;
    $user->telephone = $request->telephone;

    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    // Mise à jour des infos étudiant
    $etudiant->cni = $request->cni;
    $etudiant->codeMassar = $request->codeMassar;
    $etudiant->dateNaissance = $request->dateNaissance;
    $etudiant->villeNaissanceFR = $request->villeNaissanceFR;
    $etudiant->villeNaissanceArb = $request->villeNaissanceArb;
    $etudiant->paysArab = $request->paysArab;
    $etudiant->paysFr = $request->paysFr;
    $etudiant->nomArab = $request->nomArab;
    $etudiant->prenomArab = $request->prenomArab;
    $etudiant->adress = $request->adress;
    $etudiant->sexe = $request->sexe;
    $etudiant->handicap = $request->has('handicap');

    // Fichiers uploadés
    foreach (['bac', 'bac_2', 'bac_3', 'image_profile'] as $field) {
     
        
        if ($request->hasFile($field)) {
            $file = $request->file($field);
            $fileName = time() . '_' . $field . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('dashboard/uploads'), $fileName);
            $etudiant->$field = 'dashboard/uploads/' . $fileName;
        }
    }

    $etudiant->save();

    return redirect()->route('responsable-filiere.etudiants.index', ['niveau_id' => $etudiant->niveau_id])
    ->with('success', 'Étudiant mis à jour avec succès.');

}

  

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function MonCursus()
    {
        $niveaux = Niveau::with('filiere.modules.elementModules')->get();

        return view('Etudiant.MonCursus.index', compact('niveaux'));
    }

    public function Modules()
    {
         $modules = Module::with('elementModules')->get();

        return view('Etudiant.Modules.index', compact('modules'));
    }

    public function detail($type,$id)
    {
       if ($type === 'module') {
        $item = Module::with('elementModules')->find($id);
    } elseif ($type === 'element') {
        $item = ElementModule::with('module')->find($id);
    } else {
        abort(404);
    }

    if (!$item) {
        abort(404, 'Élément non trouvé');
    }

    return view('Etudiant.Modules.detail', compact('item', 'type'));
    }

    public function Emplois()
    {
       
        $etudiant = Auth::user()->etudiant; 
        $niveauId = $etudiant->niveau_id;

        $emplois = Emploi::where('niveau_id', $niveauId)
                        ->orderBy('semestre')
                        ->get()
                        ->groupBy('semestre');

        return view('Etudiant.Emplois.index', compact('emplois'));
    }

    public function Examens()
    {
        $etudiant = Auth::user()->etudiant; 
        $niveauId = $etudiant->niveau_id;

        $examens = Examen::where('niveau_id', $niveauId)
                        ->where('etat', 1)
                        ->orderBy('semestre')
                        ->get()
                        ->groupBy('semestre');

        return view('Etudiant.Emplois_exam.index', compact('examens'));
    }



    public function Notification()
    {
        $niveauId = Auth::user()->etudiant->niveau_id;
        $notifications = Notification::where('niveau_id', $niveauId)->latest()->get();
        return view('Etudiant.layouts.navbar', compact('notifications'));
    }
    public function ShowNotif($id)
    {
        $notification = Notification::findOrFail($id);
        if (!$notification->is_read) {
            $notification->is_read = true;
            $notification->save();
        }

    $etudiant = auth()->user()?->etudiant;

        $niveau_id = $etudiant?->niveau_id;

        $filiere_id = Niveau::find($niveau_id)?->filiere_id;

        $responsable_id = Filiere::find($filiere_id)?->responsable_id;
        $user = User::find(Responsable::find($responsable_id)?->user_id);

    

        $email_responsable = $user->email ;
        $nom_responsable =  $user->nom . ' ' . $user->prenom ;



        return view('Etudiant.notifications.show', compact('notification', 'email_responsable', 'nom_responsable'));
    }

public function fetchNotifications()
{
    $etudiant = auth()->user()?->etudiant;
    $notifications = collect();

    if ($etudiant && $etudiant->niveau_id) {
        $notifications = Notification::where('niveau_id', $etudiant->niveau_id)
            ->where(function ($query) {
                $query->whereNull('date_fin')
                      ->orWhere('date_fin', '>=', now());
            })
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        foreach ($notifications as $notif) {
            $user = optional(optional(optional($notif->niveau)->filiere)->responsable)->user;
            $notif->nom_responsable = $user ? $user->nom . ' ' . $user->prenom : 'Responsable';
        }
    }

    $count = $notifications->where('is_read', false)->count();
    return response()->json([
        'count' => $count,
        'html' => view('Etudiant.notifications.partials', ['notifications' => $notifications])->render(),
    ]);
}


public function MesNotes()
{
    return view('Etudiant.MesNotes.index');
}

public function filter(Request $request)
{
    $request->validate([
        'niveau_id' => 'required|in:1,2,3',
    ]);  

    $etudiant = Auth::user()->etudiant;

    // Récupérer les notes pour le niveau sélectionné, avec module et élément associés
    $notes = Note::where('etudiant_id', $etudiant->id)
        ->where('niveau_id', $request->niveau_id)
        ->with(['module', 'elementModule'])
        ->get()
        ->groupBy('semestre');


    // Séparer les notes de modules simples et les notes d’éléments de module
    $notesModulesSimples = collect();
    $notesAvecElements = collect();

    foreach ($notes as $semestre => $notesSemestre) {
        $notesModulesSimples[$semestre] = $notesSemestre->filter(function ($note) {
            return is_null($note->element_id); // module sans éléments
        });

        $notesAvecElements[$semestre] = $notesSemestre->filter(function ($note) {
            return !is_null($note->element_id); // élément de module
        });
    }

    $niveauLabel = match($request->niveau_id) {
        1 => 'Première année',
        2 => 'Deuxième année',
        3 => 'Troisième année',
        default => 'Année inconnue',
    };

    return view('Etudiant.MesNotes.index', [
        'notesModulesSimples' => $notesModulesSimples,
        'notesAvecElements' => $notesAvecElements,
        'niveauSelectionne' => $niveauLabel,
        'niveauId' => $request->niveau_id,
    ]);  
}




public function telechargerBulletin($semestre)
{
    $etudiant = auth()->user()->etudiant;
    
    $notes = Note::with(['module', 'elementModule']) // Assure-toi que 'element' est bien le nom de la relation
        ->where('etudiant_id', $etudiant->id)
        ->where('semestre', $semestre)
        ->get();

    $noteFirst = $notes->first();
    $noteDate = optional($noteFirst)->created_at ?? now();
    $startYear = $noteDate->month >= 9 ? $noteDate->year : $noteDate->year - 1;
    $anneeUniversitaire = $startYear . '/' . ($startYear + 1);

    $pdf = Pdf::loadView('Etudiant.MesNotes.bulletin_pdf', [
        'notes' => $notes,
        'semestre' => $semestre,
        'etudiant' => $etudiant,
        'anneeUniversitaire' => $anneeUniversitaire,
    ]);

    return $pdf->download("Bulletin_Semestre{$semestre}.pdf");
}






}
