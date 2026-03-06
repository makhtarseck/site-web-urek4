<?php

namespace App\Http\Controllers;

use App\Models\BureauMember;
use App\Models\Student;
use App\Models\Document;
use App\Models\Event;
use App\Models\News;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Affiche la page d'accueil
     */
    public function index()
    {
        // Statistiques (pour les compteurs)
        // $stats = [
        //     'members' => BureauMember::where('is_active', true)->count(),
        //     'students' => Student::count(),
        //     'documents' => Document::count(),
        //     'events' => Event::where('start_date', '>', now())->count(),
        // ];
        $stats = [
        'members' => BureauMember::count(),
        'students' => Student::count(),
        'documents' => Document::count(),
        // 'events' => Event::where('date', '>=', now())->count(),
        'events' => Event::where('start_date', '>', now())->count(),
        // 'housing_requests' => DemandeLogement::count(), // Nouveau
    ];
    
    return view('home.index', compact('stats'));
        // Récupérer 4 membres actifs du bureau
        $bureauMembers = BureauMember::where('is_active', true)
            ->orderBy('order')
            ->limit(4)
            ->get();
        
        // Événements à venir
        $upcomingEvents = Event::where('start_date', '>', now())
            ->orderBy('start_date', 'asc')
            ->limit(3)
            ->get();
        
        // Dernières actualités
        $latestNews = News::orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
        
        return view('home.index', compact(
            'stats', 
            'bureauMembers', 
            'upcomingEvents', 
            'latestNews'
        ));
    }
    
    /**
     * Page "À propos"
     */
    public function about()
    {
        return view('pages.about');
    }
    
    /**
     * Page "Nos missions"
     */
    public function missions()
    {
        return view('pages.missions');
    }
    
    /**
     * Page "Notre histoire"
     */
    public function history()
    {
        return view('pages.history');
    }
}