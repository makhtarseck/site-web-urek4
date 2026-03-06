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
}