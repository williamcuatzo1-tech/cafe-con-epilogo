<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coffee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CoffeeController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $coffees = Coffee::when($q, fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%$q%")
                ->orWhere('origin', 'like', "%$q%")))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.coffees.index', compact('coffees', 'q'));
    }

    public function create()
    {
        return view('admin.coffees.form', ['coffee' => new Coffee(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('coffees', 'public');
        }

        Coffee::create($data);

        return redirect()->route('admin.coffees.index')->with('success', 'Café agregado correctamente.');
    }

    public function edit(Coffee $coffee)
    {
        return view('admin.coffees.form', compact('coffee'));
    }

    public function update(Request $request, Coffee $coffee)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($coffee->image) {
                Storage::disk('public')->delete($coffee->image);
            }
            $data['image'] = $request->file('image')->store('coffees', 'public');
        }

        $coffee->update($data);

        return redirect()->route('admin.coffees.index')->with('success', 'Café actualizado.');
    }

    public function destroy(Coffee $coffee)
    {
        if ($coffee->image) {
            Storage::disk('public')->delete($coffee->image);
        }
        $coffee->delete();

        return redirect()->route('admin.coffees.index')->with('success', 'Café eliminado.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'origin'      => 'nullable|string|max:100',
            'roast_level' => 'nullable|in:claro,medio,oscuro',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|max:2048',
        ]);

        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}