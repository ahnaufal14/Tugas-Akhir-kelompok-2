<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MerchantVerificationController extends Controller
{
    /**
     * Menampilkan seluruh data merchant.
     */
    public function index(): View
    {
        $merchants = Merchant::with('user')
            ->latest()
            ->get();

        return view('admin.merchants.index', compact('merchants'));
    }

    /**
     * Menyetujui pendaftaran merchant.
     */
    public function approve(string $id): RedirectResponse
    {
        $merchant = Merchant::findOrFail($id);

        $merchant->update([
            'status_verifikasi' => 'verified',
        ]);

        return redirect()
            ->route('admin.merchants.index')
            ->with('success', 'Merchant berhasil disetujui.');
    }

    /**
     * Menolak pendaftaran merchant.
     */
    public function reject(string $id): RedirectResponse
    {
        $merchant = Merchant::findOrFail($id);

        $merchant->update([
            'status_verifikasi' => 'rejected',
        ]);

        return redirect()
            ->route('admin.merchants.index')
            ->with('success', 'Pendaftaran merchant berhasil ditolak.');
    }
}

