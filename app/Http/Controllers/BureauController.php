<?php

namespace App\Http\Controllers;

use App\Models\BureauMember;
use Illuminate\Http\Request;

class BureauController extends Controller
{
    /**
     * Affiche la liste des membres du bureau
     */
    public function index()
    {
        $members = BureauMember::where('is_active', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get();
        
        // Grouper par position si vous voulez
        $groupedMembers = $members->groupBy('position');
        
        return view('bureau.index', compact('members', 'groupedMembers'));
    }
    
    /**
     * Affiche un membre spécifique
     */
    public function show(BureauMember $member)
    {
        return view('bureau.show', compact('member'));
    }

    // ---------- méthodes admin ----------

    /**
     * Liste des membres pour l'administration
     */
    public function adminIndex()
    {
        if (!auth()->user()?->isAdmin()) {
            return redirect('/')->with('error', 'Accès refusé');
        }

        $members = BureauMember::orderBy('order')->orderBy('name')->get();
        return view('admin.bureau.index', compact('members'));
    }

    public function create()
    {
        if (!auth()->user()?->isAdmin()) {
            return redirect('/')->with('error', 'Accès refusé');
        }
        return view('admin.bureau.create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()?->isAdmin()) {
            return redirect('/')->with('error', 'Accès refusé');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'faculty' => 'nullable|string|max:255',
            'level' => 'nullable|string|max:50',
            'commune' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
            'order' => 'integer|min:0',
            'is_active' => 'boolean',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('bureau', 'public');
        }

        BureauMember::create($validated);
        return redirect()->route('admin.bureau.index')->with('success', 'Membre ajouté.');
    }

    public function edit(BureauMember $member)
    {
        if (!auth()->user()?->isAdmin()) {
            return redirect('/')->with('error', 'Accès refusé');
        }
        return view('admin.bureau.edit', compact('member'));
    }

    public function update(Request $request, BureauMember $member)
    {
        if (!auth()->user()?->isAdmin()) {
            return redirect('/')->with('error', 'Accès refusé');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'faculty' => 'nullable|string|max:255',
            'level' => 'nullable|string|max:50',
            'commune' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'description' => 'nullable|string',
            'order' => 'integer|min:0',
            'is_active' => 'boolean',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('bureau', 'public');
        }

        $member->update($validated);
        return redirect()->route('admin.bureau.index')->with('success', 'Membre mis à jour.');
    }

    public function destroy(BureauMember $member)
    {
        if (!auth()->user()?->isAdmin()) {
            return redirect('/')->with('error', 'Accès refusé');
        }

        if ($member->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($member->photo)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($member->photo);
        }
        $member->delete();
        return redirect()->route('admin.bureau.index')->with('success', 'Membre supprimé.');
    }
}