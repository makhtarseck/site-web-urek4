<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Affiche le formulaire d'inscription
     */
    public function create()
    {
        return view('students.create');
    }
    
    /**
     * Traite l'inscription d'un étudiant
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|unique:students',
            'email' => 'required|email|max:255|unique:students',
            'faculty' => 'required|string|max:100',
            'institution' => 'required|string|max:255',
            'year_of_study' => 'required|integer|min:1',
            'needs_housing' => 'boolean',
            'current_address' => 'nullable|string',
        ]);
        
        // Créer l'étudiant
        Student::create($validated);
        
        return redirect()->route('home')
            ->with('success', 'Inscription réussie ! Bienvenue à l\'UREK.');
    }

    /**
     * Affiche le profil étudiant pour l'utilisateur connecté
     */
    public function profile()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $demande = $user->isAdmin() ? null : $user->housingRequest;

        return view('students.profile', compact('user', 'demande'));
    }
}