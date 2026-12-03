<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MerchantController extends Controller
{
    /**
     * Menampilkan daftar merchant milik user yang login.
     */
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        $merchants = $user->merchants()
            ->latest()
            ->get();

        return view('merchants.index', compact('merchants'));
    }

    /**
     * Menampilkan form tambah merchant.
     */
    public function create()
    {
        return view('merchants.create');
    }

    /**
     * Menyimpan merchant baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jenis_usaha' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
        ]);

        /** @var User $user */
        $user = Auth::user();

        $user->merchants()->create($validated);

        return redirect()
            ->route('merchants.index')
            ->with('success', 'Data merchant berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail merchant.
     */
    public function show(string $id)
    {
        /** @var User $user */
        $user = Auth::user();

        $merchant = $user->merchants()
            ->findOrFail($id);

        return view('merchants.show', compact('merchant'));
    }

    /**
     * Menampilkan form edit merchant.
     */
    public function edit(string $id)
    {
        /** @var User $user */
        $user = Auth::user();

        $merchant = $user->merchants()
            ->findOrFail($id);

        return view('merchants.edit', compact('merchant'));
    }

    /**
     * Memperbarui data merchant.
     */
    public function update(Request $request, string $id)
    {
        /** @var User $user */
        $user = Auth::user();

        $merchant = $user->merchants()
            ->findOrFail($id);

        $validated = $request->validate([
            'nama_usaha' => 'required|string|max:255',
            'alamat' => 'required|string',
            'jenis_usaha' => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
        ]);

        $merchant->update($validated);

        return redirect()
            ->route('merchants.index')
            ->with('success', 'Data merchant berhasil diperbarui.');
    }

    /**
     * Menghapus merchant.
     */
    public function destroy(string $id)
    {
        /** @var User $user */
        $user = Auth::user();

        $merchant = $user->merchants()
            ->findOrFail($id);

        $merchant->delete();

        return redirect()
            ->route('merchants.index')
            ->with('success', 'Data merchant berhasil dihapus.');
    }
}


