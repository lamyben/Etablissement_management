<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Responsable;

class ResponsableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::where('role_id', 1)->get(['id', 'nom']);
        dd($users);
        return view('admin-etab.departement.create', compact('users'));
    }

    public function ResponsableDropdownDepart()
    {
        $responsables = Responsable::with('user')->orderBy('created_at', 'desc')->get();

        return view('admin-etab.departement.create', compact('responsables'));         
    }

    public function ResponsableDropdownFiliere()
    {
        $responsables = Responsable::with('user')->orderBy('created_at', 'desc')->get();

        return view('responsable-depart.filieres.create', compact('responsables'));         
    }
    
    public function ResponsableDropdownEdit()
    {
        // $responsables = Responsable::with('user')->orderBy('created_at', 'desc')->get();
        // dd($responsables);
        // return view('admin-etab.departement.edit', compact('responsables'));         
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
