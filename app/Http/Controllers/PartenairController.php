<?php

namespace App\Http\Controllers;
use App\Models\Partenair;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;

class PartenairController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $partenairs = Partenair::latest()->get();
        return view('admin-etab.partenairs.index', compact('partenairs'));
    }

    public function detail($id)
    {
        $partenair = Partenair::findOrFail($id);
        return view('admin-etab.partenairs.detail', compact('partenair'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin-etab.partenairs.create');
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
            $imagePath = $request->file('logo')->store('partenairs', 'public');
        }
        Partenair::create([
            'nom' => $request->nom,
            'description' => $request->description,
            'logo' => $imagePath,
            'etablissement_id' => 1,
        ]);
        return redirect()->route('admin-etab.partenairs.index')->with('success', 'Partenair créée avec succès !');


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
        $partenair = Partenair::findOrFail($id);
        return view('admin-etab.partenairs.edit', compact('partenair'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $partenair = Partenair::findOrFail($id);
    
        $request->validate([
            'nom' => 'required|string|max:255',
            'description' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
          
        ]);

        if ($request->hasFile('logo')) {
            if ($partenair->imageAnnonce && Storage::disk('public')->exists($partenair->imageAnnonce)) {
                Storage::disk('public')->delete($partenair->imageAnnonce);
            }
    
            $imagePath = $request->file('logo')->store('partenairs', 'public');
            $partenair->imageAnnonce = $imagePath;
        }

        $partenair->nom = $request->nom;
        $partenair->description = $request->description;
            
        $partenair->save();
        return redirect()->route('admin-etab.partenairs.index')->with('success', 'Partenairs mise à jour avec succès !');


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $partenair = Partenair::findOrFail($id);
    
        if ($partenair->imageAnnonce && Storage::disk('public')->exists($partenair->imageAnnonce)) {
            Storage::disk('public')->delete($partenair->logo);
        }
    
        $partenair->delete();
    
        return redirect()->route('admin-etab.partenairs.index')->with('success', 'Partenair supprimé avec succès !');
    }
}
