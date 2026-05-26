<?php

namespace App\Http\Controllers;
use App\Models\Module;
use App\Models\Filiere;
use App\Models\ElementModule;
use Illuminate\Support\Facades\Auth;
  use Illuminate\Support\Facades\DB;
use App\Models\Professeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index($filiere_id)
    // {
    //     $modules = Module::with('elementModules')
    //                     ->where('filiere_id', $filiere_id)
    //                     ->get();

    //     return view('responsable-filiere.modules.index', compact('modules'));
    // }

    public function index($filiere_id, $niveau_id)
    {
        $modules = Module::with('elementModules')
            ->where('filiere_id', $filiere_id)
            ->when($niveau_id, fn ($q) => $q->where('niveau_id', $niveau_id)) 
            ->get();

        return view('responsable-filiere.modules.index', compact('modules', 'filiere_id', 'niveau_id'));
    }


    /**
     * Show the form for creating a new resource.
     */
  public function create($niveau_id)
{
    // Récupérer tous les professeurs avec leur utilisateur lié (nom/prénom)
    $professeurs = Professeur::with('user')->get();

    // Retourner la vue avec les données nécessaires
    return view('responsable-filiere.modules.create', compact('professeurs','niveau_id'));
}


    /**
     * Store a newly created resource in storage.
     */
 



public function store(Request $request)
{
    $user        = Auth::user(); 
    $responsable = $user->responsable;
    $filiere     = Filiere::where('responsable_id', $responsable->id)->firstOrFail();
    $filiere_id  = $filiere->id;

    $request->validate([
        'intitule'      => 'required|string',
        'description'   => 'nullable|string',
        'horaire'       => 'nullable|numeric',
        'niveau_id'     => 'required|exists:niveaux,id',
        'professeur_id' => 'nullable|exists:professeurs,id',  // prof du module

        // === Champs des éléments (venant de ta vue) ===
        'nom_element'               => 'array',
        'nom_element.*'             => 'required|string',
        'description_element'       => 'array',
        'description_element.*'     => 'nullable|string',
        'volume_horaire'            => 'array',
        'volume_horaire.*'          => 'nullable|numeric',

        // Nouveaux
        'pourcentage_element'       => 'array',
        'pourcentage_element.*'     => 'required|numeric|min:0|max:100',

        'professeur_element_id'     => 'array',
        'professeur_element_id.*'   => 'nullable|exists:professeurs,id',
    ]);

    try {
        DB::transaction(function () use ($request, $filiere_id) {

            // 1) Création du module
            $module = Module::create([
                'intitule'      => $request->intitule,
                'description'   => $request->description,
                'volumeHoraire' => $request->horaire,
                'filiere_id'    => $filiere_id,
                'niveau_id'     => $request->niveau_id,
                'professeur_id' => $request->professeur_id, // prof du module (optionnel)
            ]);

            // 2) Insertion des éléments
            $noms        = $request->input('nom_element', []);
            $descs       = $request->input('description_element', []);
            $volumes     = $request->input('volume_horaire', []);
            $pours       = $request->input('pourcentage', []);
            $profIdsElem = $request->input('professeur_element_id', []);

            foreach ($noms as $i => $nom) {
                if (!trim($nom)) {
                    continue;
                }

                ElementModule::create([
                    'nom'            => $nom,
                    'description'    => $descs[$i]        ?? null,
                    'pourcentage'    => $pours[$i]        ?? null,
                    'volume_horaire' => $volumes[$i]      ?? null,
                    'module_id'      => $module->id,
                    'niveau_id'      => $request->niveau_id,
                    'professeur_id'  => $profIdsElem[$i]  ?? null,
                ]);
            }

        });

        return redirect()
            ->route('responsable-filiere.modules.index', [
                'filiere_id' => $filiere_id,
                'niveau_id'  => $request->niveau_id,
            ])->with('success', 'Module et éléments créés avec succès.');

    } catch (\Throwable $e) {
        Log::error('Erreur création module/éléments: '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);
        return back()->withInput()->with('error', 'Une erreur est survenue lors de la création.');
    }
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
    public function edit($id)
    {
        $module = Module::with('elementModules')->findOrFail($id);
        $professeurs = Professeur::with('user')->get();

        return view('responsable-filiere.modules.edit', compact('module', 'professeurs'));
    }


    /**
     * Update the specified resource in storage.
     */
  public function update(Request $request, $id)
{
    $module = Module::findOrFail($id);

    $request->validate([
        'intitule' => 'required|string|max:255', 
        'description' => 'nullable|string',
        'horaire' => 'nullable|string',
        'professeur_id' => 'nullable|exists:professeurs,id',
        'elements' => 'nullable|array',
        'elements.*.nom' => 'required_with:elements|string',
        'elements.*.pourcentage' => 'required_with:elements|numeric|min:0|max:100',
        'elements.*.professeur_id' => 'nullable|exists:professeurs,id',
    ]);

    // Mise à jour du module principal
    $module->update([
        'intitule' => $request->intitule,
        'description' => $request->description,
        'horaire' => $request->horaire,
        'professeur_id' => $request->professeur_id,
    ]);

    // Supprimer tous les anciens éléments
    $module->elementModules()->delete();

    // Ajouter les nouveaux éléments
    if ($request->has('elements')) {
        foreach ($request->elements as $elementData) {
            $module->elementModules()->create([
                'nom' => $elementData['nom'],
                'pourcentage' => $elementData['pourcentage'],
                'professeur_id' => $elementData['professeur_id'] ?? null,
            ]);
        }
    }

return redirect()->route('responsable-filiere.modules.index', [
    'filiere_id' => $module->filiere_id,
    'niveau_id' => $module->niveau_id,
])->with('success', 'Module mis à jour avec succès.');

}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
