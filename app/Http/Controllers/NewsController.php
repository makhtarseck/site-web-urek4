<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    /**
     * Affiche la liste des actualités
     */
    public function index()
    {
        $news = News::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->paginate(6);
        
        return view('news.index', compact('news'));
    }
    
    /**
     * Affiche une actualité spécifique
     */
    public function show(News $news)
    {
        // Incrémenter le compteur de vues
        $news->increment('views');
        
        return view('news.show', compact('news'));
    }
}