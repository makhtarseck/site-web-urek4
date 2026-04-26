<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Document;
use App\Models\Event;
use App\Models\DemandeLogement;
use App\Models\BureauMember;

class PageController extends Controller
{
    /**
     * Page d'accueil
     */
    public function home()
    {
        $stats = [
            'members' => BureauMember::where('is_active', true)->count(),
            'students' => User::where('role', 'student')->count(),
            'documents' => Document::where('is_approved', true)->count(),
            'events' => Event::where('start_date', '>=', now())->count(),
            'housing_requests' => DemandeLogement::count(),
        ];

        return view('home.index', compact('stats'));
    }

    /**
     * Page À propos
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Page Histoire
     */
    public function history()
    {
        return view('pages.history');
    }

    /**
     * Page Missions
     */
    public function missions()
    {
        return view('pages.missions');
    }

    /**
     * Page Contact - formulaire
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Traitement du formulaire contact
     */
    public function storeContact(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        // Créer le message de contact
        \App\Models\ContactMessage::create($validated);

        return redirect()->route('contact')->with('success', 'Votre message a été envoyé avec succès. Nous vous répondrons bientôt.');
    }
}
