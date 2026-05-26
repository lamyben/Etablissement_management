<?php

namespace App\Http\Controllers\admin_etab;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Professeur;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class ProfesseurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $user = Auth::user();
        $etablissementId = $user->etablissement_id;
    
        $userIds = User::where('etablissement_id', $etablissementId)->pluck('id');
        $professeurs = Professeur::whereIn('user_id', $userIds)->with('user')->get();

        return view('admin-etab.professeur.list', compact('professeurs'));
    

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('admin-etab.professeur.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'telephone' => 'required|string|max:20',
            'password' => 'required|string|min:6',
            'DateFct' => 'required|date',
            'Specialite' => 'required|string|max:255',
            'date_quit' => 'nullable|date',
            'retraite' => 'required|boolean',
        ]);

        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password),
            'role_id' => 2,
            'etablissement_id' => 1,
        ]);

        Professeur::create([
            'DateFct' => $request->DateFct,
            'Specialite' => $request->Specialite,
            'date_quit' => $request->date_quit,          
            'retraite' => $request->retraite,           
            'user_id' => $user->id,
        ]);

        return redirect()->back()->with('success', 'Professeur ajouté avec succès.');
    }


    /**
     * Display the specified resource.
     */
      public function show($id)
    {
        $professeur = Professeur::with('user')->findOrFail($id);
        return view('admin-etab.professeur.detail', compact('professeur'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $professeur = Professeur::with('user')->findOrFail($id);
        return view('admin-etab.professeur.edit', compact('professeur'));


    }

    /**
     * Update the specified resource in storage.
     */
 public function update(Request $request, $id)
{
    $professeur = Professeur::with('user')->findOrFail($id);
    $user = $professeur->user;

    $request->validate([
        'nom' => 'required|string',
        'prenom' => 'required|string',
        'email' => 'required|email|unique:users,email,' . $user->id,
        'telephone' => 'required|string',
        'DateFct' => 'required|date',
        'Specialite' => 'required|string',
        'date_quit' => 'nullable|date',
        'retraite' => 'required|boolean',
        'password' => 'nullable|string|min:6',
    ]);

    // Mise à jour de l'utilisateur
    $user->nom = $request->nom;
    $user->prenom = $request->prenom;
    $user->email = $request->email;
    $user->telephone = $request->telephone;
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }
    $user->save();

    // Mise à jour du professeur
    $professeur->update([
        'DateFct' => $request->DateFct,
        'Specialite' => $request->Specialite,
        'date_quit' => $request->date_quit,
        'retraite' => $request->retraite,
    ]);

    return redirect()->route('admin-etab.professeur.list')->with('success', 'Professeur mis à jour avec succès.');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
