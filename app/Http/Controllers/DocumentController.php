<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Display documents list
     */
    public function index()
    {
        $query = Document::query();

        if (!Auth::user()?->isAdmin()) {
            $query->where('is_approved', true);
        }

        if ($faculty = request('faculty')) {
            $query->where('faculty', $faculty);
        }
        if ($year = request('year')) {
            $query->where('year', $year);
        }
        if ($subject = request('subject')) {
            $query->where('subject', 'like', '%' . $subject . '%');
        }

        $documents = $query->orderBy('faculty')->orderBy('year')->orderBy('subject')->get();

        // for filter dropdowns (limit to accessible docs)
        $filterQuery = Document::query();
        if (!Auth::user()?->isAdmin()) {
            $filterQuery->where('is_approved', true);
        }
        $faculties = $filterQuery->select('faculty')->distinct()->pluck('faculty');
        $years = $filterQuery->select('year')->distinct()->pluck('year');

        return view('documents.index', compact('documents', 'faculties', 'years'));
    }
    
    /**
     * Show form to create new document (Admin only)
     */
    public function create()
    {
        if (!Auth::user()?->isAdmin()) {
            return redirect('/')->with('error', 'Accès refusé');
        }
        return view('documents.create');
    }

    /**
     * Store new document (Admin only)
     */
    public function store(Request $request)
    {
        if (!Auth::user()?->isAdmin()) {
            return redirect('/')->with('error', 'Accès refusé');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,zip,ppt,pptx',
            'category' => 'required|string',
            'faculty' => 'required|string',
            'year' => 'required|integer',
            'subject' => 'required|string|max:255',
            'teacher' => 'nullable|string|max:255',
        ]);

        // Renommer 'name' en 'title' pour la base de données
        $validated['title'] = $validated['name'];
        unset($validated['name']);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('documents', 'public');
            $validated['file_path'] = $path;
            $validated['is_approved'] = true;
            $validated['file_name'] = $request->file('file')->getClientOriginalName();
            $validated['file_size'] = $request->file('file')->getSize();
            $validated['file_type'] = $request->file('file')->getClientOriginalExtension();
        }

        if (Auth::check()) {
            $validated['uploaded_by'] = Auth::id();
        }

        Document::create($validated);

        return redirect()->route('documents.index')->with('success', 'Document ajouté avec succès');
    }

    /**
     * Show document details
     */
    public function show(Document $document)
    {
        // Incrémenter le compteur de téléchargements
        if (Auth::check()) {
            $document->increment('download_count');
        }
        
        return view('documents.show', compact('document'));
    }

    /**
     * Download document
     */
    public function download(Document $document)
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Vous devez vous connecter pour télécharger');
        }

        $document->increment('download_count');

        // Enregistrer le téléchargement
        \App\Models\DocumentDownload::create([
            'document_id' => $document->id,
            'user_id' => Auth::id(),
            'downloaded_at' => now(),
        ]);
        
        return Storage::disk('public')->download($document->file_path, $document->name . '.' . pathinfo($document->file_path, PATHINFO_EXTENSION));
    }

    /**
     * Historique des téléchargements pour l'utilisateur
     */
    public function downloadHistory()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $downloads = \App\Models\DocumentDownload::where('user_id', Auth::id())
            ->with('document')
            ->orderBy('downloaded_at', 'desc')
            ->paginate(10);

        return view('documents.history', compact('downloads'));
    }

    /**
     * Delete document (Admin only)
     */
    public function destroy(Document $document)
    {
        if (!Auth::user()?->isAdmin()) {
            return redirect('/')->with('error', 'Accès refusé');
        }

        if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document supprimé');
    }
}