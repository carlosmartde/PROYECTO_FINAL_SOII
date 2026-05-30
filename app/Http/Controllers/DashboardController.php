<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Category;
use App\Models\AuditLog;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        
        // Estadísticas
        $totalContacts = Contact::where('user_id', $user->id)->count();
        $favoriteContacts = Contact::where('user_id', $user->id)->where('is_favorite', true)->count();
        $trashedContacts = Contact::where('user_id', $user->id)->onlyTrashed()->count();
        $totalCategories = Category::where('user_id', $user->id)->count();
        $recentActivities = AuditLog::where('user_id', $user->id)->latest()->limit(5)->get();
        
        // Contactos recientes
        $recentContacts = Contact::where('user_id', $user->id)
            ->with('image', 'categories')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalContacts',
            'favoriteContacts',
            'trashedContacts',
            'totalCategories',
            'recentActivities',
            'recentContacts'
        ));
    }
}
