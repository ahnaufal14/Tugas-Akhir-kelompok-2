<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\FoodSurplus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClaimController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $claims = Claim::with('foodSurplus')
        ->where('penerima_id', auth()->id())
        ->latest()
        ->paginate(10);

    return view('claims.index', compact('claims'));
}
    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $foodSurpluses = FoodSurplus::where('status', 'available')
        ->where('quantity', '>', 0)
        ->latest()
        ->get();

    return view('claims.create', compact('foodSurpluses'));
}
    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $validated = $request->validate([
        'food_surplus_id' => ['required', 'integer', 'exists:food_surpluses,id'],
        'jumlah_klaim' => ['required', 'integer', 'min:1'],
    ]);

    DB::transaction(function () use ($validated) {
        $foodSurplus = FoodSurplus::whereKey($validated['food_surplus_id'])
            ->lockForUpdate()
            ->firstOrFail();

        if (
            $foodSurplus->status !== 'available' ||
            $foodSurplus->quantity < $validated['jumlah_klaim']
        ) {
            throw ValidationException::withMessages([
                'jumlah_klaim' => 'Stok makanan tidak mencukupi.',
            ]);
        }

        $foodSurplus->quantity -= $validated['jumlah_klaim'];

        if ($foodSurplus->quantity === 0) {
            $foodSurplus->status = 'claimed';
        }

        $foodSurplus->save();

        Claim::create([
            'food_surplus_id' => $foodSurplus->id,
            'penerima_id' => auth()->id(),
            'jumlah_klaim' => $validated['jumlah_klaim'],
            'status_klaim' => 'pending',
            'tanggal_klaim' => now(),
        ]);
    });

    return redirect()
        ->route('claims.index')
        ->with('success', 'Klaim makanan berhasil diajukan!');
}
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
public function adminIndex()
{
    $claims = Claim::with(['foodSurplus', 'penerima'])
        ->latest()
        ->paginate(10);

    return view('admin.claims.index', compact('claims'));
}

public function approve(string $id)
{
    DB::transaction(function () use ($id) {
        $claim = Claim::whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($claim->status_klaim !== 'pending') {
            throw ValidationException::withMessages([
                'claim' => 'Klaim ini sudah diproses.',
            ]);
        }

        $claim->status_klaim = 'approved';
        $claim->save();
    });

    return redirect()
        ->route('admin.claims.index')
        ->with('success', 'Klaim berhasil disetujui.');
}

public function reject(string $id)
{
    DB::transaction(function () use ($id) {
        $claim = Claim::whereKey($id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($claim->status_klaim !== 'pending') {
            throw ValidationException::withMessages([
                'claim' => 'Klaim ini sudah diproses.',
            ]);
        }

        $foodSurplus = FoodSurplus::whereKey($claim->food_surplus_id)
            ->lockForUpdate()
            ->firstOrFail();

        $foodSurplus->quantity += $claim->jumlah_klaim;

        if ($foodSurplus->status === 'claimed') {
            $foodSurplus->status = 'available';
        }

        $foodSurplus->save();

        $claim->status_klaim = 'rejected';
        $claim->save();
    });

    return redirect()
        ->route('admin.claims.index')
        ->with('success', 'Klaim ditolak dan stok berhasil dikembalikan.');
}
}
