<?php

namespace App\Http\Controllers;
use App\Models\ElementModule;
use App\Models\Professeur;
use Illuminate\Http\Request;

class ElementModuleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($id)
    {
        // Récupérer uniquement les éléments liés au module donné
        $elements = ElementModule::with('professeur.user')
                    ->where('module_id', $id)
                    ->get();

        return view('responsable-filiere.elements-module.index', compact('elements'));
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
    public function edit($id)
    {
        $element = ElementModule::findOrFail($id);
        $professeurs = Professeur::with('user')->get();

        return view('responsable-filiere.elements-module.edit', compact('element', 'professeurs'));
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
