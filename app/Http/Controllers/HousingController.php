<?php

namespace App\Http\Controllers;

use App\Models\DemandeLogement;
use Illuminate\Http\Request;

class HousingController extends Controller
{
    public function index()
    {
        // Les admins ne doivent pas utiliser l'interface de demande de logement grand public
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.housing.requests')->with('error', 'Les administrateurs ne peuvent pas soumettre de demandes ici. Utilisez le tableau de bord admin.');
        }

        // Page d'accueil de la plateforme logement : demande actuelle de l'étudiant
        $demande = null;

        if (auth()->check()) {
            $demande = auth()->user()->housingRequest;
        }

        return view('housing.index', compact('demande'));
    }

    public function create()
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.housing.requests')->with('error', 'Les administrateurs ne peuvent pas créer de demande de logement ici.');
        }

        return view('housing.create');
    }

    public function store(Request $request)
    {
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.housing.requests')->with('error', 'Les administrateurs ne peuvent pas créer de demande de logement ici.');
        }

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

        // si l'utilisateur est connecté, relier la demande à son compte
        if (auth()->check()) {
            $validated['user_id'] = auth()->id();
        }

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
        // seulement l'admin ou le propriétaire peuvent modifier
        if (!auth()->check() || (!auth()->user()->isAdmin() && $demande->user_id !== auth()->id())) {
            return redirect('/')->with('error', 'Accès refusé');
        }
        return view('housing.edit', compact('demande'));
    }

    public function update(Request $request, $id)
    {
        $demande = DemandeLogement::findOrFail($id);
        if (!auth()->check() || (!auth()->user()->isAdmin() && $demande->user_id !== auth()->id())) {
            return redirect('/')->with('error', 'Accès refusé');
        }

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

        return redirect()->route('housing.index')
            ->with('success', 'Votre demande a été modifiée avec succès !');
    }
}