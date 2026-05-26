<?php

namespace App\Http\Controllers;
use App\Models\Emploi;
use App\Models\Niveau;

use Illuminate\Http\Request;

class EmploiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
    {
        $emplois = Emploi::with('niveau')->get();
        return view('responsable-filiere.emplois_temps.index', compact('emplois'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $niveaux = Niveau::with('filiere')->get();
        return view('responsable-filiere.emplois_temps.create', compact('niveaux'));
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    $request->validate([
        'niveau_id' => 'required|exists:niveaux,id',
        'semestre' => 'required|string|max:255',
        'path' => 'required|string', 
    ]);

    Emploi::create([
        'niveau_id' => $request->niveau_id,
        'semestre' => $request->semestre,
        'path' => $request->path, 
    ]);

    return redirect()->route('responsable-filiere.emplois_temps.index')->with('success', 'Emploi du temps ajouté avec succès.');
}



    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $emploi = Emploi::findOrFail($id);

        return view('responsable-filiere.emplois_temps.show', compact('emploi'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $emploi = Emploi::findOrFail($id);
        $niveaux = Niveau::all();
        return view('responsable-filiere.emplois_temps.edit', compact('emploi', 'niveaux'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
        {
            $request->validate([
                'niveau_id' => 'required|exists:niveaux,id',
                'semestre' => 'required',
                'path' => 'nullable|file|mimes:pdf|max:250',
            ]);

            $emploi = Emploi::findOrFail($id);
            $emploi->niveau_id = $request->niveau_id;
            $emploi->semestre = $request->semestre;

            if ($request->hasFile('path')) {
                $fichier = $request->file('path');
                $path = $fichier->store('emplois', 'public');
                $emploi->path = $path;
            }

            $emploi->save();

            return redirect()->route('responsable-filiere.emplois_temps.index')->with('success', 'Emploi mis à jour avec succès.');
        }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

public function upload(Request $request)
{
    $request->validate([
        'path' => 'required|file|mimes:pdf|max:51200', // max 50MB
    ]);

    if ($request->hasFile('path')) {
        $file = $request->file('path');
        $path = $file->store('emplois', 'public');
        return response($path, 200);
    }

    return response('Fichier manquant', 422);
}

}
