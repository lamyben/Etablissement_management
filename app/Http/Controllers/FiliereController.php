<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Filiere;
use App\Models\Responsable;
use App\Models\Departement;
use App\Models\Programme;
use App\Models\User;
use App\Models\Niveau;
use App\Models\Etudiant;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user=User::whereId(Auth::id())
       ->with('responsable')
       ->first();

        $departement = Departement::where('responsable_id',$user->responsable->id)->first();
        $filieres = Filiere::with('responsable.user')->where('departement_id',$departement->id)->get();
    
        return view('responsable-depart.filieres.index', compact('filieres'));
    }


    
    
    
    
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $programmes = Programme::all();
        $responsables = Responsable::with('user')->orderBy('created_at', 'desc')->get();
        return view('responsable-depart.filieres.create', compact('programmes','responsables'));

    }

    /**
     * Store a newly created resource in storage.
     */
 
    
     public function store(Request $request)
     {
        //  dd($request->all());
         $responsableFiliere = (int) $request->responsable_id;
     
         
         $user = Auth::user();
     
         
         $responsableDepartement = Responsable::where('user_id', $user->id)->first();
         $departement = Departement::where('responsable_id', $responsableDepartement->id)->first();
     
         
         $request->validate([
             'nom' => 'required|string|max:255',
             'responsable_id' => 'required|integer', // Vérifier que le responsable existe
             'description' => 'required|string',
             'type' => 'required|string|max:255', // Ajout du champ type
         ]);
     
         Filiere::create([
             'nom' => $request->nom,
             'description' => $request->description,
             'responsable_id' => $responsableFiliere, 
             'departement_id' => $departement->id, 
             'type' => $request->type, 
         ]);
     
                // Redirection avec message de succès
                session()->flash('success', 'Filiere ajoute avec succès.');

                return redirect()->route('responsable-depart.filieres.index');
     }
     

     

     //Details sur filiere selectionée

     public function detail(Filiere $filiere) {

        return view('responsable-depart.filieres.detail', compact('filiere'));

    }

    /**
     * Display the specified resource.
     */
    public function showFiliere()
    {
        $user = Auth::user(); 
    
        $responsable = Responsable::where('user_id', $user->id)->first();
    
    
        $filiere = Filiere::where('responsable_id', $responsable->id)->first();
    
        return view('responsable-filiere.filieres.index', compact('filiere'));
    }
    
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $filiere = Filiere::findOrFail($id);
        $programmes = Programme::all();
        $responsables = Responsable::with('user')->orderBy('created_at', 'desc')->get();
    
        return view('responsable-depart.filieres.edit', compact('filiere', 'responsables','programmes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validation des données
        $validatedData =$request->validate([
            'nom' => 'required|string|max:255',
            'responsable_id' => 'nullable|exists:responsables,id',
            'description' => 'nullable|string',
            'type' => 'required|string|max:255',
        ]);

        // Récupérer la filiere
        $filiere = Filiere::findOrFail($id);

        $filiere->update($validatedData);

        // Redirection avec message de succès
        session()->flash('success', 'Filiere mis à jour avec succès.');

        return redirect()->route('responsable-depart.filieres.index');
    }


    public function editFiliere()
    {
        $user = Auth::user(); 
        $responsable = Responsable::where('user_id', $user->id)->first();
        $filiere = Filiere::where('responsable_id', $responsable->id)->first();

        return view('responsable-filiere.filieres.edit', compact('filiere'));
    }

    public function updateFiliere(Request $request, string $id)
    {
        // dd($request->all());

        $filiere = Filiere::findOrFail($id);

        $data = [
            'nom' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
        ];

        // Valider uniquement les champs envoyés
        $validatedData = $request->validate($data);




        // Mise à jour des champs fournis
        $filiere->update($validatedData);

        return redirect()->route('responsable-filiere.filieres.index')->with('success', 'filiere mise à jour avec succès !');
    }
 
    /**
     * afficher tout les etudiants de la filiere.
     */
  
    
     public function indexEtudiants()
     {
         $user = Auth::user(); 
     
         $responsable = Responsable::where('user_id', $user->id)->first();
     
         $filiereId = Filiere::where('responsable_id', $responsable->id)->pluck('id');
     
         // On charge aussi la relation 'niveau' ici
         $etudiants = Etudiant::with(['user', 'niveau'])
                         ->whereIn('filiere_id', $filiereId)
                         ->get();
     
         return view('responsable-filiere.filieres.ToutEtudiants', compact('etudiants'));
     }
     
     
     
    



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
