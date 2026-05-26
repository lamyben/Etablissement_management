<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Etablissement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Etudiant;
use App\Models\Filiere;


class EtablissementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()

    {
        $etablissement = Etablissement::first();

        return view('admin-etab.etablissement.index', compact('etablissement'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $etablissement = Etablissement::first(); 
        return view('admin-etab.etablissement.edit', compact('etablissement'));
    }

    /**
     * Update the specified resource in storage.
     */


     public function update(Request $request, string $id)
     {       
         // dd($request->all());
 
         $etablissement = Etablissement::findOrFail($id);
     
         $data = [
             'nom' => 'sometimes|required|string|max:255',
             'description' => 'sometimes|nullable|string',
             'dateFondation' => 'sometimes|required|date',
             'adress' => 'sometimes|required|string|max:255',
             'e-mail' => 'sometimes|required|email|max:255|unique:etablissements,e-mail,' . $id,
             'logo_navbar' => 'sometimes|nullable|image|mimes:jpeg,png,jpg|max:300',
             'logo_Dashboard' => 'sometimes|nullable|image|mimes:jpeg,png,jpg|max:300',
             'image_Accueil' => 'sometimes|nullable|image|mimes:jpeg,png,jpg|max:300',
 
 
         ]; 
     
         // Valider uniquement les champs envoyés
         $validatedData = $request->validate($data);
     
         // Vérifier si une nouvelle image a été envoyée
         foreach (['logo_navbar', 'logo_Dashboard', 'image_Accueil'] as $field) {
             if ($request->hasFile($field)) {
                 $image = $request->file($field);
                 $imageName = time() . '_' . $field . '.' . $image->getClientOriginalExtension();
                 $image->move(public_path('dashboard/uploads'), $imageName);
                 $validatedData[$field] = 'dashboard/uploads/' . $imageName;
             }
         }
         
     
         // Mise à jour des champs fournis
         $etablissement->update($validatedData);
     
         return redirect()->route('admin-etab.etablissement.index')->with('success', 'Établissement mis à jour avec succès !');
     }
     
         public function ListeFilieres(string $id)
    {
        // Charger uniquement les filières appartenant au département spécifié
        $filieres = Filiere::with('responsable.user')
                            ->where('departement_id', $id)
                            ->get();
    
        // Envoyer les données à la vue
        return view('admin-etab.departement.listFilieres', compact('filieres'));
    }

    public function showFiliere(Filiere $filiere) {

        return view('admin-etab.departement.showFiliere', compact('filiere'));

    }




//     public function update(Request $request, string $id)
// {       
//     $etablissement = Etablissement::findOrFail($id);

//     $data = [
//         'nom' => 'sometimes|required|string|max:255',
//         'description' => 'sometimes|nullable|string',
//         'dateFondation' => 'sometimes|required|date',
//         'adress' => 'sometimes|required|string|max:255',
//         'e-mail' => 'sometimes|required|email|max:255|unique:etablissements,e-mail,' . $id,
//         'logo_navbar' => 'sometimes|nullable|image|mimes:jpeg|max:307200', 
//         'logo_Dashboard' => 'sometimes|nullable|image|mimes:jpeg,png,jpg|max:307200',
//         'image_Accueil' => 'sometimes|nullable|image|mimes:jpeg,png,jpg|max:307200',
//     ];

//     // Valider uniquement les champs envoyés
//     $validatedData = $request->validate($data);

//     // Vérifier si une nouvelle image a été envoyée
//     foreach (['logo_navbar', 'logo_Dashboard', 'image_Accueil'] as $field) {
//         if ($request->hasFile($field)) {
//             $image = $request->file($field);

//             // Vérifier la taille et le type de l'image
//             if ($image->getSize() > 307200) {
//                 return back()->withErrors([$field => ' * L\'image ne doit pas dépasser 300 KB.'])->withInput();
//             }
//             if (!in_array($image->getClientOriginalExtension(), ['jpeg', 'jpg', 'png'])) {
//                 return back()->withErrors([$field => 'Seuls les fichiers JPG, JPEG et PNG sont autorisés.'])->withInput();
//             }

//             // Sauvegarde de l'image
//             $imageName = time() . '_' . $field . '.' . $image->getClientOriginalExtension();
//             $image->move(public_path('dashboard/uploads'), $imageName);
//             $validatedData[$field] = 'dashboard/uploads/' . $imageName;
//         }
//     }
//     // Mise à jour des champs fournis
//     $etablissement->update($validatedData);

//     return redirect()->route('admin-etab.etablissement.index')->with('success', 'Établissement mis à jour avec succès !');
// }


/**
     * affiche tout les etudiants de l'etablissement.
     */
    public function indexEtudiants()
    {
        $user = Auth::user();
        $etablissementId = $user->etablissement_id;
    
        $userIds = User::where('etablissement_id', $etablissementId)->pluck('id');
    
        $etudiants = Etudiant::whereIn('user_id', $userIds)->with('user')->get();
    
        return view('admin-etab.etudiants.ToutEtudiants', compact('etudiants'));
    }
    
    public function detailsEtudiants($id)
    {
        $etudiant = Etudiant::with('niveau.filiere')->findOrFail($id);
        return view('admin-etab.etudiants.details', compact('etudiant'));
    }  


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
  