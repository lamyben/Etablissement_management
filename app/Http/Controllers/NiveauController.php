<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\Filiere;
use App\Models\Responsable;
use Illuminate\Http\Request;
use App\Models\Niveau;

class NiveauController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index()
    // {        
    //     $niveaux = Niveau::with('filiere')->get(); 
    
    //     return view('responsable-filiere.niveaux.index', compact('niveaux'));
    // }

 public function index()
{
    // Récupérer le responsable lié à l'utilisateur connecté
    $responsable = Responsable::where('user_id', auth()->id())->first();

    if (!$responsable) {
        abort(403, 'Aucun responsable associé à cet utilisateur.');
    }

    // Récupérer les niveaux des filières gérées par ce responsable
    $niveaux = Niveau::with('filiere')
        ->whereHas('filiere', function ($q) use ($responsable) {
            $q->where('responsable_id', $responsable->id);
        })
        ->get();

    return view('responsable-filiere.niveaux.index', compact('niveaux'));
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('responsable-filiere.niveaux.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user(); 
    
        $responsable = Responsable::where('user_id', $user->id)->first();

        $filiere = Filiere::where('responsable_id', $responsable->id)->first();
    
        $request->validate([
            'nom' => 'required|string|max:255',
            // 'description' => 'required|string',
        ]);
    
        // Création du niveau en l'associant à la filière du responsable
        Niveau::create([
            'nom' => $request->nom,
            // 'description' => $request->description,
            'filiere_id' => $filiere->id, 
        ]);
    
        return redirect()->route('responsable-filiere.niveaux.index')
            ->with('success', 'Niveau ajouté avec succès.');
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
