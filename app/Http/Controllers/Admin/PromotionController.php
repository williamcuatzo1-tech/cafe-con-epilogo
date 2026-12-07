<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PromotionController extends Controller
{
    public function index(Request $request)
    {
        $tipo = $request->query('tipo');

        $promotions = Promotion::when($tipo, fn ($q) => $q->where('type', $tipo))
            ->orderBy('type')->orderBy('sort_order')->latest()
            ->paginate(12)->withQueryString();

        return view('admin.promotions.index', compact('promotions', 'tipo'));
    }

    public function create()
    {
        return view('admin.promotions.form', ['promotion' => new Promotion(['type' => 'promocion', 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('promotions', 'public');
        }
        Promotion::create($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Publicación creada.');
    }

    public function edit(Promotion $promotion)
    {
        return view('admin.promotions.form', compact('promotion'));
    }

    public function update(Request $request, Promotion $promotion)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            if ($promotion->image) {
                Storage::disk('public')->delete($promotion->image);
            }
            $data['image'] = $request->file('image')->store('promotions', 'public');
        }
        $promotion->update($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Publicación actualizada.');
    }

    public function destroy(Promotion $promotion)
    {
        if ($promotion->image) {
            Storage::disk('public')->delete($promotion->image);
        }
        $promotion->delete();

        return back()->with('success', 'Publicación eliminada.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'type'        => 'required|in:promocion,evento',
            'title'       => 'required|string|max:255',
            'kicker'      => 'nullable|string|max:100',
            'highlight'   => 'nullable|string|max:60',
            'description' => 'nullable|string',
            'starts_at'   => 'nullable|date',
            'ends_at'     => 'nullable|date|after_or_equal:starts_at',
            'event_at'    => 'nullable|date',
            'location'    => 'nullable|string|max:150',
            'button_text' => 'nullable|string|max:40',
            'button_url'  => 'nullable|string|max:255',
            'sort_order'  => 'nullable|integer|min:0',
            'image'       => 'nullable|image|max:4096',
        ]);

        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        if ($data['type'] !== 'evento') {
            $data['event_at'] = null;
            $data['location'] = null;
        }

        return $data;
    }
}