<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Niveau;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Affiche la liste des notifications.
     */
    public function index()
    {
        $notifications = Notification::with('niveau')->latest()->get();
        return view('responsable-filiere.notifications.index', compact('notifications'));
    }

    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        $niveaux = Niveau::all();
        return view('responsable-filiere.notifications.create', compact('niveaux'));
    }

    /**
     * Enregistre une nouvelle notification.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'niveau_id' => 'required|exists:niveaux,id',
        ]);

        Notification::create($request->all());

        return redirect()->route('responsable-filiere.notifications.index')->with('success', 'Notification ajoutée avec succès.');
    }

    /**
     * Affiche le formulaire d’édition.
     */
    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        $niveaux = Niveau::all();

        return view('responsable-filiere.notifications.edit', compact('notification', 'niveaux'));
    }

    /**
     * Met à jour une notification existante.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'niveau_id' => 'required|exists:niveaux,id',
        ]);

        $notification = Notification::findOrFail($id);
        $notification->update($request->all());

        return redirect()->route('responsable-filiere.notifications.index')->with('success', 'Notification mise à jour avec succès.');
    }

        public function destroy(string $id)
    {
        //
    }

    public function details($id)
{
    $notification = Notification::with('niveau')->findOrFail($id);
    return view('responsable-filiere.notifications.details', compact('notification'));
}

}


