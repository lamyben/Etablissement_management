<?php

namespace App\Http\Controllers;
use App\Models\Examen;
use App\Models\Niveau;
use Illuminate\Support\Str;


use Illuminate\Http\Request;

class ExamenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $examens = Examen::with('niveau')->get();
        return view('responsable-filiere.emplois_exam.index', compact('examens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $niveaux = Niveau::with('filiere')->get();
        return view('responsable-filiere.emplois_exam.create', compact('niveaux'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'niveau_id' => 'required|exists:niveaux,id',
            'semestre' => 'required|string',
            'session' => 'required|string',
            'path' => 'required|string', // Chemin du fichier retourné par FilePond
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        Examen::create([
            'niveau_id' => $request->niveau_id,
            'semestre' => $request->semestre,
            'session' => $request->session,
            'path' => $request->path,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
            'etat' => true, 
        ]);

        return redirect()->route('responsable-filiere.emplois_exam.index')
            ->with('success', 'Examen ajouté avec succès.');
    }

public function upload(Request $request)
{
    if ($request->hasFile('path')) {
        $file = $request->file('path');

        $request->validate([
            'path' => 'required|mimes:pdf|max:10240',
        ]);

        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('examens', $filename, 'public');

        return response($path, 200);

    }

    return response()->json(['message' => 'Aucun fichier reçu'], 422);
}




    /**
     * Display the specified resource.
     */
    public function show($id)
        {
            $examen = Examen::findOrFail($id);

            return view('responsable-filiere.emplois_exam.show', compact('examen'));
        }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $examen = Examen::findOrFail($id);
        $niveaux = Niveau::with('filiere')->get();
        return view('responsable-filiere.emplois_exam.edit', compact('examen', 'niveaux'));
    }


    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $examen = Examen::findOrFail($id);

    $request->validate([
        'niveau_id' => 'required|exists:niveaux,id',
        'semestre' => 'required|string',
        'session' => 'required|string',
        'date_debut' => 'nullable|date',
        'date_fin' => 'nullable|date|after_or_equal:date_debut',
        'path' => 'nullable|string', // plus 'required'
    ]);

    // Si un nouveau fichier a été uploadé via FilePond
    $path = $request->filled('path') ? $request->path : $request->old_path;

    $examen->update([
        'niveau_id' => $request->niveau_id,
        'semestre' => $request->semestre,
        'session' => $request->session,
        'path' => $path,
        'date_debut' => $request->date_debut,
        'date_fin' => $request->date_fin,
        'etat' => true,
    ]);

    return redirect()->route('responsable-filiere.emplois_exam.index')
        ->with('success', 'Examen modifié avec succès.');
}



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
