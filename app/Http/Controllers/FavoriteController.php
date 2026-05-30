<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Favorite;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function toggle(Request $request, Contact $contacto)
    {
        abort_if($contacto->user_id !== auth()->id(), 403);

        $favorite = Favorite::where('user_id', auth()->id())
            ->where('contact_id', $contacto->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $contacto->update(['is_favorite' => false]);
            return back()->with('success', 'Contacto eliminado de favoritos.');
        }

        Favorite::create([
            'user_id' => auth()->id(),
            'contact_id' => $contacto->id,
        ]);

        $contacto->update(['is_favorite' => true]);
        return back()->with('success', 'Contacto agregado a favoritos.');
    }
}
