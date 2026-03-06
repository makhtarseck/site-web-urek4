<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    /**
     * Affiche la liste des documents
     */
    public function index()
    {
        $documents = Document::where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('documents.index', compact('documents'));
    }
    
    /**
     * Affiche un document spécifique
     */
    public function show(Document $document)
    {
        // Incrémenter le compteur de téléchargements
        $document->increment('download_count');
        
        return view('documents.show', compact('document'));
    }
}