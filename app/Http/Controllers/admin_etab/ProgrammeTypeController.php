<?php

namespace App\Http\Controllers\admin_etab;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Programme;


class ProgrammeTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $programmes = Programme::all();
        return view('admin-etab.programme-types.index', compact('programmes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin-etab.programme-types.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'nom' => 'required|string|max:255|unique:programmes,nom',
            'description' => 'nullable|string',
            'duree' => 'required|integer|min:1',
        ]);

        Programme::create($request->all());
        return redirect()->route('admin-etab.programme-types.index')->with('message', 'nouveau programme a ete inseree avec success');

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
        $programme = Programme::findOrFail($id); 
        return view('admin-etab.programme-types.edit', compact('programme'));  
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255|unique:programmes,nom,',
            'description' => 'nullable|string',
            'duree' => 'required|integer|min:1',
        ]);
        $programme = Programme::findOrFail($id);
        $programme->update($validatedData);

        return redirect()->route('admin-etab.programme-types.index')->with('message', 'ce programme a ete modifie avec success');
 

    }

    public function ProgrammeTypeDropdown()
    {
        $programmes = Programme::all();
        

        return view('responsable-depart.filieres.create', compact('programmes'));        
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
