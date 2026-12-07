<?php

namespace App\Http\Controllers;

use App\Models\Promotion;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::visible()->where('type', 'promocion')->orderBy('sort_order')->get();
        $events = Promotion::upcomingEvents()->get();

        return view('promotions.index', compact('promotions', 'events'));
    }
}