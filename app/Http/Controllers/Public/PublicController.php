<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Dod;

class PublicController extends Controller
{
    public function index()
    {
        // Busca todos os DODs com seus relacionamentos para montar a timeline
        // Ordena pelos mais recentes
        $dods = Dod::with(['user', 'items', 'suprimento.user', 'items.compras'])
                   ->orderBy('created_at', 'desc')
                   ->get();

        return view('public.timeline', compact('dods'));
    }
}