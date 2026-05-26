<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;
use App\Models\Club;

class ClubController extends Controller 
{
    /** 
     * Display a listing of the resource.
     */
    public function index()
    {
        $clubs = Club::latest()->get();
        return view('admin-etab.clubs.index', compact('clubs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function detail($id)
    {
        $club = Club::findOrFail($id);
        return view('admin-etab.clubs.detail', compact('club'));
    }

    public function create()
    {
        return view('admin-etab.clubs.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
          
        ]);

        $imagePath = null;
        if ($request->hasFile('logo')) {
            $imagePath = $request->file('logo')->store('clubs', 'public');
        }
        Club::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'logo' => $imagePath,
            'etablissement_id' => 1,
        ]);
        return redirect()->route('admin-etab.clubs.index')->with('success', 'Club créée avec succès !');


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
        $club = Club::findOrFail($id);
        return view('admin-etab.clubs.edit', compact('club'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $club = Club::findOrFail($id);
    
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
          
        ]);

        if ($request->hasFile('logo')) {
            if ($club->imageAnnonce && Storage::disk('public')->exists($club->imageAnnonce)) {
                Storage::disk('public')->delete($club->imageAnnonce);
            }
    
            $imagePath = $request->file('logo')->store('clubs', 'public');
            $club->imageAnnonce = $imagePath;
        }

        $club->nom = $request->nom;
        $club->description = $request->description;
            
        $club->save();
        return redirect()->route('admin-etab.clubs.index')->with('success', 'Clubs mise à jour avec succès !');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $club = Club::findOrFail($id);
    
        if ($club->imageAnnonce && Storage::disk('public')->exists($club->imageAnnonce)) {
            Storage::disk('public')->delete($club->logo);
        }
    
        $club->delete();
    
        return redirect()->route('admin-etab.clubs.index')->with('success', 'Club supprimé avec succès !');
    }
}
