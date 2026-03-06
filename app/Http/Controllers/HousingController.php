<?php

namespace App\Http\Controllers;

use App\Models\DemandeLogement;
use Illuminate\Http\Request;

class HousingController extends Controller
{
    public function index()
    {
        // Page d'accueil de la plateforme logement
        return view('housing.index');
    }

    public function create()
    {
        return view('housing.create');
    }

    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|unique:demandes_logements,email',
            'commune' => 'required|string|max:100',
            'niveau' => 'required|in:L1,L2,L3,M1,M2,DR',
            'faculte' => 'required|string|max:100',
            'departement' => 'required|string|max:100',
            'famille_dakar' => 'required|boolean',
            'lieu_famille' => 'nullable|required_if:famille_dakar,1|string|max:200',
            'est_loge' => 'required|boolean',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        // Création de la demande
        $demande = DemandeLogement::create($validated);

        return redirect()->route('housing.merci', $demande->id)
            ->with('success', 'Votre demande a été enregistrée avec succès !');
    }

    public function merci($id)
    {
        $demande = DemandeLogement::findOrFail($id);
        return view('housing.merci', compact('demande'));
    }

    // Formulaire de modification (avec token)
    public function edit($id)
    {
        $demande = DemandeLogement::findOrFail($id);
        return view('housing.edit', compact('demande'));
    }

    public function update(Request $request, $id)
    {
        $demande = DemandeLogement::findOrFail($id);

        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'telephone' => 'required|string|max:20',
            'email' => 'required|email|unique:demandes_logements,email,' . $id,
            'commune' => 'required|string|max:100',
            'niveau' => 'required|in:L1,L2,L3,M1,M2,DR',
            'faculte' => 'required|string|max:100',
            'departement' => 'required|string|max:100',
            'famille_dakar' => 'required|boolean',
            'lieu_famille' => 'nullable|required_if:famille_dakar,1|string|max:200',
            'est_loge' => 'required|boolean',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        $demande->update($validated);

        return redirect()->route('housing.edit', $demande->id)
            ->with('success', 'Votre demande a été modifiée avec succès !');
    }
}