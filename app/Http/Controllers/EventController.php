<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Affiche la liste des événements
     */
    public function index()
    {
        $events = Event::where('is_published', true)
            ->orderBy('start_date', 'asc')
            ->paginate(9);
        
        return view('events.index', compact('events'));
    }
    
    /**
     * Affiche un événement spécifique
     */
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }
}