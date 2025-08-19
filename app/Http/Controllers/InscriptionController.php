<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class InscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Inscription::query();

        // Appliquer la recherche
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Appliquer le filtre par statut
        if ($request->filled('statut')) {
            $query->byStatut($request->statut);
        }

        // Ordonner par priorité puis par date
        $query->ordered();

        // Paginer les résultats (10 par page)
        $inscriptions = $query->paginate(10)->withQueryString();

        return view('listing', compact('inscriptions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('formulaire');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:inscriptions,email',
            'telephone' => 'nullable|string|max:20',
            'date_inscription' => 'required|date',
            'statut' => 'required|in:en-attente,validee,dossier-incomplet,annulee',
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'adresse e-mail est obligatoire.',
            'email.email' => 'L\'adresse e-mail doit être valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'date_inscription.required' => 'La date d\'inscription est obligatoire.',
            'date_inscription.date' => 'La date d\'inscription doit être une date valide.',
            'statut.required' => 'Le statut est obligatoire.',
            'statut.in' => 'Le statut sélectionné n\'est pas valide.',
        ]);

        // Gérer le champ prioritaire (checkbox)
        $validatedData['est_prioritaire'] = $request->has('est_prioritaire');

        Inscription::create($validatedData);

        return redirect()->route('inscriptions.index')
                        ->with('success', 'Inscription créée avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Inscription $inscription): View
    {
        return view('inscription.show', compact('inscription'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Inscription $inscription): View
    {
        return view('inscription.edit', compact('inscription'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inscription $inscription): RedirectResponse
    {
        $validatedData = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:inscriptions,email,' . $inscription->id,
            'telephone' => 'nullable|string|max:20',
            'date_inscription' => 'required|date',
            'statut' => 'required|in:en-attente,validee,dossier-incomplet,annulee',
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'adresse e-mail est obligatoire.',
            'email.email' => 'L\'adresse e-mail doit être valide.',
            'email.unique' => 'Cette adresse e-mail est déjà utilisée.',
            'date_inscription.required' => 'La date d\'inscription est obligatoire.',
            'date_inscription.date' => 'La date d\'inscription doit être une date valide.',
            'statut.required' => 'Le statut est obligatoire.',
            'statut.in' => 'Le statut sélectionné n\'est pas valide.',
        ]);

        // Gérer le champ prioritaire (checkbox)
        $validatedData['est_prioritaire'] = $request->has('est_prioritaire');

        $inscription->update($validatedData);

        return redirect()->route('inscriptions.index')
                        ->with('success', 'Inscription mise à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Inscription $inscription): RedirectResponse
    {
        $inscription->delete();

        return redirect()->route('inscriptions.index')
                        ->with('success', 'Inscription supprimée avec succès !');
    }

    /**
     * Toggle the priority status of an inscription.
     */
    public function togglePriority(Inscription $inscription): RedirectResponse
    {
        $inscription->togglePriority();

        $message = $inscription->est_prioritaire 
            ? 'Inscription marquée comme prioritaire !' 
            : 'Priorité retirée de l\'inscription !';

        return redirect()->route('inscriptions.index')
                        ->with('success', $message);
    }
}
