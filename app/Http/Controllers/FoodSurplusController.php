<?php

namespace App\Http\Controllers;

use App\Models\FoodSurplus;
use Illuminate\Http\Request;

class FoodSurplusController extends Controller
{
    public function index()
    {
        $surpluses = FoodSurplus::latest()->paginate(10);

        return view('food_surpluses.index', compact('surpluses'));
    }

    public function create()
    {
        return view('food_surpluses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit' => ['required', 'string', 'max:30'],
            'expired_at' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:30'],
        ]);

        FoodSurplus::create($validated);

        return redirect()
            ->route('food-surpluses.index')
            ->with('success', 'Data food surplus berhasil ditambahkan.');
    }

    public function edit(FoodSurplus $foodSurplus)
    {
        return view('food_surpluses.edit', compact('foodSurplus'));
    }

    public function update(Request $request, FoodSurplus $foodSurplus)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit' => ['required', 'string', 'max:30'],
            'expired_at' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:30'],
        ]);

        $foodSurplus->update($validated);

        return redirect()
            ->route('food-surpluses.index')
            ->with('success', 'Data food surplus berhasil diperbarui.');
    }

    public function destroy(FoodSurplus $foodSurplus)
    {
        $foodSurplus->delete();

        return redirect()
            ->route('food-surpluses.index')
            ->with('success', 'Data food surplus berhasil dihapus.');
    }
}