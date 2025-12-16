<?php

namespace App\Http\Controllers;

use App\Models\Partition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PartitionController extends Controller
{
    /**
     * Liste des partitions
     */
    public function index(Request $request)
    {
        $query = Partition::query();

        // 🔎 Filtres combinables
        if ($request->filled('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->filled('composer')) {
            $query->where('composer', 'like', '%' . $request->composer . '%');
        }

        if ($request->filled('genre')) {
            $query->where('genre', $request->genre);
        }

        $partitions = $query
            ->orderBy('created_at', 'desc')
            ->paginate(9)
            ->withQueryString();

        return view('partitions.index', compact('partitions'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $this->authorizeRole();

        return view('partitions.create');
    }

    /**
     * Enregistrement d’une partition
     */
    public function store(Request $request)
    {
        $this->authorizeRole();

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'composer'    => 'required|string|max:255',
            'genre'       => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'pdf'         => 'required|file|mimes:pdf|max:5120',
            'musicxml'    => 'required|file|mimes:xml|max:5120',
        ]);

        $pdfPath = $request->file('pdf')->store('partitions/pdf', 'public');
        $xmlPath = $request->file('musicxml')->store('partitions/xml', 'public');

        Partition::create([
            'title'         => $validated['title'],
            'composer'      => $validated['composer'],
            'genre'         => $validated['genre'] ?? null,
            'description'   => $validated['description'] ?? null,
            'pdf_path'      => $pdfPath,
            'musicxml_path' => $xmlPath,
            'user_id'       => auth()->id(),
        ]);

        return redirect()
            ->route('partitions.index')
            ->with('status', 'Partition créée avec succès 🎼')
            ->with('status_type', 'success');
    }

    /**
     * Affichage d’une partition
     */
    public function show(Partition $partition)
    {
        $partition->load('arrangements');

        return view('partitions.show', compact('partition'));
    }

    /**
     * Formulaire d’édition
     */
    public function edit(Partition $partition)
    {
        $this->authorizeOwner($partition);

        return view('partitions.edit', compact('partition'));
    }

    /**
     * Mise à jour
     */
    public function update(Request $request, Partition $partition)
    {
        $this->authorizeOwner($partition);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'composer'    => 'required|string|max:255',
            'genre'       => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'pdf'         => 'nullable|file|mimes:pdf|max:5120',
            'musicxml'    => 'nullable|file|mimes:xml|max:5120',
        ]);

        // 📄 PDF
        if ($request->hasFile('pdf')) {
            Storage::disk('public')->delete($partition->pdf_path);
            $partition->pdf_path = $request->file('pdf')->store('partitions/pdf', 'public');
        }

        // 🎼 MusicXML → suppression des arrangements
        if ($request->hasFile('musicxml')) {
            Storage::disk('public')->delete($partition->musicxml_path);
            $partition->musicxml_path = $request->file('musicxml')->store('partitions/xml', 'public');

            $partition->arrangements()->delete();
        }

        $partition->update($validated);

        return redirect()
            ->route('partitions.show', $partition)
            ->with('status', 'Partition modifiée avec succès')
            ->with('status_type', 'success');
    }

    /**
     * Suppression
     */
    public function destroy(Partition $partition)
    {
        $this->authorizeOwner($partition);

        if ($partition->arrangements()->count() > 0) {
            return back()
                ->with('status', 'Impossible de supprimer une partition avec des arrangements')
                ->with('status_type', 'error');
        }

        Storage::disk('public')->delete([
            $partition->pdf_path,
            $partition->musicxml_path
        ]);

        $partition->delete();

        return redirect()
            ->route('partitions.index')
            ->with('status', 'Partition supprimée')
            ->with('status_type', 'success');
    }

    /**
     * 🔐 Helpers autorisation
     */
    private function authorizeRole()
    {
        abort_unless(
            auth()->check() && in_array(auth()->user()->role, ['admin', 'arranger'], true),
            403
        );
    }

    private function authorizeOwner(Partition $partition)
    {
        abort_unless(
            auth()->check() &&
            in_array(auth()->user()->role, ['admin', 'arranger'], true) &&
            (auth()->user()->role === 'admin' || auth()->id() === $partition->user_id),
            403
        );
    }
}
