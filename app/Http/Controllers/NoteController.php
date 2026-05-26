<?php

namespace App\Http\Controllers;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\Etudiant;
use App\Models\Niveau;
use App\Models\ElementModule;
use App\Models\Note;
use App\Imports\NotesImport;
use Illuminate\Support\Facades\Auth;
use App\Exports\NotesTemplateExport;
use App\Models\Filiere;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Str;


class NoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */


    public function index(Request $request)
    {
        
        $niveauId = $request->input('niveau_id');
        $notes = collect();

        if ($niveauId) {
        $user=Auth::user();
        $responsable = $user->responsable;
        $filiere     = Filiere::where('responsable_id', $responsable->id)->firstOrFail();
        $filiereId = $filiere->id;
            $notes = Note::with([
                    'etudiant.user',
                    'module',
                    'elementModule.module' 
                ])
                ->where('filiere_id', $filiereId)
                ->where('niveau_id', $niveauId)
                ->get();

        }

        return view('responsable-filiere.notes.index', compact('notes', 'niveauId'));
    }




    public function create()
    {
        // Récupère tous les modules (pour le template caché)
        $modules = Module::all();

        return view('responsable-filiere.notes.create', compact('modules'));
    }


public function getEtudiantsEtModules($niveauId)
{
    $etudiants = Etudiant::where('niveau_id', $niveauId)
        ->with('user:id,nom,prenom') // charge uniquement les colonnes nécessaires
        ->get();

    $modules = Module::where('niveau_id', $niveauId)->get(['id', 'intitule']);

    // Transforme les étudiants pour envoyer id et nom complet
    $etudiantsTransformed = $etudiants->map(function($etudiant) {
        return [
            'id' => $etudiant->id,
            'nom' => $etudiant->user->nom ?? '',
            'prenom' => $etudiant->user->prenom ?? '',
        ];
    });

    return response()->json([
        'etudiants' => $etudiantsTransformed,
        'modules' => $modules,
    ]);
}



public function getElements($moduleId)
{
    try {
        $elements = ElementModule::where('module_id', $moduleId)
            ->select('id', 'nom') // <-- pas "intitule"
            ->get();

        return response()->json(['elements' => $elements]);
    } catch (\Throwable $e) {
        Log::error("getElementsByModule($moduleId) failed: ".$e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json(['message' => 'Erreur serveur'], 500);
    }
}





public function downloadTemplate(Request $request)
{
    $user        = Auth::user();
    $responsable = $user->responsable;
    $filiere     = Filiere::where('responsable_id', $responsable->id)->firstOrFail();

    $validated = $request->validate([
        'niveau_id'  => 'required|exists:niveaux,id',
        'module_id'  => 'required|exists:modules,id',
        'session'    => 'required|in:normale,rattrapage',
        'semestre'   => 'required|string|max:10',
        'element_id' => 'nullable|exists:element_modules,id',
    ]);

    $elementId = $validated['element_id'] ?? null;

    $niveau = Niveau::where('id', $validated['niveau_id'])
        ->where('filiere_id', $filiere->id)
        ->firstOrFail();

    $moduleQuery = Module::where('id', $validated['module_id'])
        ->where('filiere_id', $filiere->id)
        ->where('niveau_id', $niveau->id);

    $module = $moduleQuery->with(['elementModules' => function ($q) use ($elementId) {
        $q->select('id', 'module_id', 'nom');
        if ($elementId) {
            $q->where('id', $elementId);
        }
    }])->firstOrFail();

    if ($elementId && $module->elementModules->isEmpty()) {
        abort(404, "L'élément sélectionné n'appartient pas à ce module.");
    }

    $etudiants = Etudiant::with('user')
        ->where('niveau_id', $niveau->id)
        ->get();

    $hasElements = $module->elementModules->isNotEmpty();
    $rows = collect();

    foreach ($etudiants as $e) {
        $cni         = optional($e->user)->cni ?? $e->cni ?? '';
        $codeMassar  = $e->codeMassar;
        $nom         = optional($e->user)->nom ?? '';
        $prenom      = optional($e->user)->prenom ?? '';

        if ($hasElements) {
            foreach ($module->elementModules as $el) {
                $rows->push([
                    'niveau'      => $niveau->nom,
                    'niveau_id'   => $niveau->id,
                    'session'     => $validated['session'],
                    'semestre'    => $validated['semestre'],
                    'module'      => $module->intitule,
                    'module_id'   => $module->id,
                    'element'     => $el->nom,
                    'element_id'  => $el->id,
                    'filiere'     => $filiere->nom,
                    'filiere_id'  => $filiere->id,
                    'etudiant_id' => $e->id,
                    'codeMassar'  => $codeMassar,
                    'cni'         => $cni,
                    'nom'         => $nom,
                    'prenom'      => $prenom,
                    'note'        => null,
                ]);
            }
        } else {
            $rows->push([
                'niveau'      => $niveau->nom,
                'niveau_id'   => $niveau->id,
                'session'     => $validated['session'],
                'semestre'    => $validated['semestre'],
                'module'      => $module->intitule,
                'module_id'   => $module->id,
                'element'     => null,
                'element_id'  => null,
                'filiere'     => $filiere->nom,
                'filiere_id'  => $filiere->id,
                'etudiant_id' => $e->id,
                'codeMassar'  => $codeMassar,
                'cni'         => $cni,
                'nom'         => $nom,
                'prenom'      => $prenom,
                'note'        => null,
            ]);
        }
    }

    // 🟢 Ajout des nouveaux en-têtes ici
    $headings = [
        'niveau',
        'niveau_id',
        'session',
        'semestre',
        'module',
        'module_id',
        'element',
        'element_id',
        'filiere',
        'filiere_id',
        'etudiant_id',
        'codeMassar',
        'cni',
        'nom',
        'prenom',
        'note',
    ];


    $nomFichier = 'notes_' .
        Str::slug($filiere->nom, '_') . '_' .
        Str::slug($niveau->nom, '_') . '_' .
        $validated['semestre'] . '_' .
        $validated['session'] . '_' .
        now()->format('Ymd_His') . '.xlsx';

    return Excel::download(
        new NotesTemplateExport($rows, $headings),
        $nomFichier
    );
}







public function uploadExcel(Request $request)
{
    $request->validate([
        'file' => 'required|file|mimes:xlsx,xls,csv|max:2048',
    ]);

    $responsable = Auth::user()->responsable;
    $filiere = Filiere::where('responsable_id', $responsable->id)->firstOrFail();

    $import = new NotesImport($filiere->id);

    try {
        Excel::import($import, $request->file('file'));
    } catch (\Throwable $e) {
        return response()->json([
            'error' => 'Erreur lors de l\'import : ' . $e->getMessage()
        ], 422);
    }

    $errors = $import->getErrors();

    if (count($errors)) {
        return response()->json([
            'warning' => 'Import terminé avec des erreurs.',
            'import_errors' => $errors
        ]);
    }

    return response()->json(['success' => 'Notes importées avec succès !']);
}





    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $responsable = Auth::user()->responsable;
    $filiere = Filiere::where('responsable_id', $responsable->id)->firstOrFail();

    $request->validate([
        'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:2048',
    ]);

    $import = new NotesImport($filiere->id);

    try {
        Excel::import($import, $request->file('excel_file'));
    } catch (\Throwable $e) {
        return back()->withErrors(['excel_file' => 'Erreur lors de l\'import : ' . $e->getMessage()]);
    }

    $errors = $import->getErrors();

    if (count($errors)) {
        return back()
            ->with('warning', 'Import terminé avec des erreurs.')
            ->with('import_errors', $errors);
    }

    return back()->with('success', 'Notes importées avec succès !');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
