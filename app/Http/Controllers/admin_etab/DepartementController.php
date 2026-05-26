<?php

namespace App\Http\Controllers\admin_etab;

use Illuminate\Support\Facades\Auth;
use App\Models\Responsable;
use App\Models\Departement;
use App\Models\Etudiant;
use App\Models\Filiere;
use App\Models\Niveau;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DepartementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$departements = Departement::all(); 
        $departements = Departement::with(['responsable' => function ($q) {
            $q->with('user');
        }])
            ->get();

        return view('admin-etab.departement.index', compact('departements'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $responsables = Responsable::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin-etab.departement.create', compact('responsables'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //return $request->all();

        $request->validate([
            'nom' => 'required',
            'responsable_id' => 'required',
            'description' => 'required',


        ]);

        Departement::create($request->all());
        return redirect()->route('admin-etab.departement.index')->with('departement_insere', 'nouveau departement a ete inseree avec success');
    }

    /**
     * Display the specified resource.
     */
    public function detail(Departement $departement)
    {
        return view('admin-etab.departement.detail', compact('departement'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $departement = Departement::findOrFail($id);


        $responsables = Responsable::with('user')->orderBy('created_at', 'desc')->get();

        return view('admin-etab.departement.edit', compact('departement', 'responsables'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, String $id)
    {

        // Validation des données
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'responsable_id' => 'nullable|exists:responsables,id',
            'description' => 'nullable|string',
        ]);

        // Récupérer le département
        $departement = Departement::findOrFail($id);

        $departement->update($validatedData);

        // Redirection avec message de succès
        session()->flash('success', 'Département mis à jour avec succès.');

        return redirect()->route('admin-etab.departement.index');
    }
    //Responsable-filiere partie departement

    public function showDepart()
    {
        $departement = Departement::first();

        return view('responsable-depart.departement.index', compact('departement'));
    }

    public function editDepart()
    {
        $departement = Departement::first();
        return view('responsable-depart.departement.edit', compact('departement'));
    }

    public function updateDepart(Request $request, string $id)
    {
        // dd($request->all());

        $departement = Departement::findOrFail($id);

        $data = [
            'nom' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
        ];

        // Valider uniquement les champs envoyés
        $validatedData = $request->validate($data);




        // Mise à jour des champs fournis
        $departement->update($validatedData);

        return redirect()->route('responsable-depart.departement.index')->with('success', 'departement mis à jour avec succès !');
    }


     /**
     * affiche les niveaux .
     */

     public function niveauxListe()
     {        
         $niveaux = Niveau::with('filiere')->get(); 
     
         return view('responsable-depart.niveaux.index', compact('niveaux'));
     }

    /**
     * affiche tout les etudiants du departement.
     */
    public function indexEtudiants()
     {
         $user = Auth::user(); 

         $responsable = Responsable::where('user_id', $user->id)->first();
     
         $departementId = Departement::where('responsable_id', $responsable->id)->pluck('id');
     
         $filieresIds = Filiere::where('departement_id', $departementId)->pluck('id');

         $etudiants = Etudiant::whereIn('filiere_id', $filieresIds)->get();
     
        
        //  dd($filieresId, $etudiants);
     
         return view('responsable-depart.etudiants.ToutEtudiants', compact('etudiants'));
     }

     public function detailsEtudiants($id)
     {
         $etudiant = Etudiant::with('niveau.filiere')->findOrFail($id);
         return view('responsable-depart.etudiants.details', compact('etudiant'));
     }  


     public function etudiantsListe($id)
     {
 
         $etudiants = Etudiant::where('niveau_id', $id)->get();
 
         $niveau = $id;
 
         return view('responsable-depart.etudiants.index', compact('etudiants', 'niveau'));
     }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
