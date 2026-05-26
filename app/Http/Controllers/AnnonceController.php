<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;
use App\Models\Annonce;


class AnnonceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $annonces = Annonce::latest()->get();
        return view('admin-etab.annonces.index', compact('annonces'));
    }
    


    public function detail($id)
    {
        $annonce = Annonce::findOrFail($id);
        return view('admin-etab.annonces.detail', compact('annonce'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin-etab.annonces.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'imageAnnonce' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'published' => 'nullable|date',
            'finished' => 'nullable|date|after_or_equal:published',
        ]);
    
        $imagePath = null;
        if ($request->hasFile('imageAnnonce')) {
            $imagePath = $request->file('imageAnnonce')->store('annonces', 'public');
        }
    
        Annonce::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'imageAnnonce' => $imagePath,
            'published' => $request->published,
            'finished' => $request->finished,
            'etablissement_id' => 1,
        ]);
    
        return redirect()->route('admin-etab.annonces.index')->with('success', 'Annonce créée avec succès !');
    }
    
    



    /**
     * Display the specified resource.
     */

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $annonce = Annonce::findOrFail($id);
        return view('admin-etab.annonces.edit', compact('annonce'));
    }

    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $annonce = Annonce::findOrFail($id);
    
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'imageAnnonce' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'published' => 'nullable|date',
            'finished' => 'nullable|date|after_or_equal:published',
        ]);
    
        if ($request->hasFile('imageAnnonce')) {
            if ($annonce->imageAnnonce && Storage::disk('public')->exists($annonce->imageAnnonce)) {
                Storage::disk('public')->delete($annonce->imageAnnonce);
            }
    
            $imagePath = $request->file('imageAnnonce')->store('annonces', 'public');
            $annonce->imageAnnonce = $imagePath;
        }
    
        $annonce->titre = $request->titre;
        $annonce->description = $request->description;
        $annonce->published = $request->published;
        $annonce->finished = $request->finished;
    
        $annonce->save();
    
        return redirect()->route('admin-etab.annonces.index')->with('success', 'Annonce mise à jour avec succès !');
    }
    
    
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $annonce = Annonce::findOrFail($id);
    
        if ($annonce->imageAnnonce && Storage::disk('public')->exists($annonce->imageAnnonce)) {
            Storage::disk('public')->delete($annonce->imageAnnonce);
        }
    
        $annonce->delete();
    
        return redirect()->route('admin-etab.annonces.index')->with('success', 'Annonce supprimée avec succès !');
    }
}
