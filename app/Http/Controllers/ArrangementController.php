<?php

namespace App\Http\Controllers;

use App\Models\Arrangement;
use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArrangementController extends Controller
{
    /**
     * Affiche un arrangement spécifique (Page "Voir / Écouter").
     */
    public function show(Arrangement $arrangement)
    {
        // Charge les relations pour éviter les requêtes N+1 et afficher les infos auteur/partition
        $arrangement->load(['user', 'partition', 'comments', 'votes']);

        return view('arrangements.show', compact('arrangement'));
    }

    /**
     * Enregistre un nouvel arrangement en base de données.
     */
    public function store(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'partition_id' => 'required|exists:partitions,id',
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string|max:2000',
            'file_pdf'     => 'nullable|file|mimes:pdf|max:10240', // Max 10Mo
            'file_audio'   => 'nullable|file|mimes:mp3,wav,ogg|max:20480', // Max 20Mo
        ]);

        // 2. Gestion des fichiers
        $pdfPath = null;
        if ($request->hasFile('file_pdf')) {
            $pdfPath = $request->file('file_pdf')->store('arrangements/pdf', 'public');
        }

        $audioPath = null;
        if ($request->hasFile('file_audio')) {
            $audioPath = $request->file('file_audio')->store('arrangements/audio', 'public');
        }

        // 3. Création
        Arrangement::create([
            'user_id'      => Auth::id(), // L'auteur est l'utilisateur connecté
            'partition_id' => $validated['partition_id'],
            'title'        => $validated['title'],
            'description'  => $validated['description'] ?? null,
            'file_pdf'     => $pdfPath,
            'file_audio'   => $audioPath,
        ]);

        return back()
            ->with('status', 'Votre arrangement a été publié avec succès !')
            ->with('status_type', 'success');
    }

    /**
     * Met à jour un arrangement existant.
     */
    public function update(Request $request, Arrangement $arrangement)
    {
        // La vérification des droits (Admin ou Propriétaire) est gérée par le Middleware/Policy dans les routes

        // 1. Validation
        $validated = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string|max:2000',
            'file_pdf'     => 'nullable|file|mimes:pdf|max:10240',
            'file_audio'   => 'nullable|file|mimes:mp3,wav,ogg|max:20480',
        ]);

        // 2. Gestion des fichiers (Remplacement)

        // PDF
        if ($request->hasFile('file_pdf')) {
            // Supprime l'ancien fichier s'il existe
            if ($arrangement->file_pdf) {
                Storage::disk('public')->delete($arrangement->file_pdf);
            }
            $arrangement->file_pdf = $request->file('file_pdf')->store('arrangements/pdf', 'public');
        }

        // Audio
        if ($request->hasFile('file_audio')) {
            if ($arrangement->file_audio) {
                Storage::disk('public')->delete($arrangement->file_audio);
            }
            $arrangement->file_audio = $request->file('file_audio')->store('arrangements/audio', 'public');
        }

        // 3. Mise à jour des champs texte
        $arrangement->title = $validated['title'];
        $arrangement->description = $validated['description'] ?? $arrangement->description;

        $arrangement->save();

        return back()
            ->with('status', 'Arrangement modifié avec succès.')
            ->with('status_type', 'success');
    }

    /**
     * Supprime un arrangement et ses fichiers associés.
     */
    public function destroy(Arrangement $arrangement)
    {
        // 1. Suppression des fichiers physiques
        if ($arrangement->file_pdf) {
            Storage::disk('public')->delete($arrangement->file_pdf);
        }

        if ($arrangement->file_audio) {
            Storage::disk('public')->delete($arrangement->file_audio);
        }

        // 2. Suppression en BDD
        $arrangement->delete();

        // Redirection vers la liste
        return redirect('/arrangements')
            ->with('status', 'L\'arrangement a été supprimé.')
            ->with('status_type', 'success'); // ou 'warning' selon votre préférence
    }
}
