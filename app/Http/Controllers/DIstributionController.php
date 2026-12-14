<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Distribution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DistributionController extends Controller
{
    /**
     * Daftar penyaluran milik penerima yang sedang login,
     * beserta klaim approved yang belum punya bukti penyaluran.
     */
    public function index(): View
    {
        $distributions = Distribution::with('claim.foodSurplus')
            ->whereHas('claim', fn ($q) => $q->where('penerima_id', auth()->id()))
            ->latest()
            ->paginate(10);

        $pendingClaims = Claim::with('foodSurplus')
            ->where('penerima_id', auth()->id())
            ->where('status_klaim', 'approved')
            ->doesntHave('distribution')
            ->latest()
            ->get();

        return view('distributions.index', compact('distributions', 'pendingClaims'));
    }

    /**
     * Form upload bukti serah terima untuk satu klaim.
     */
    public function create(Claim $claim): View|RedirectResponse
    {
        $this->authorizeClaim($claim);

        if ($claim->distribution()->exists()) {
            return redirect()
                ->route('distributions.show', $claim->distribution)
                ->with('success', 'Bukti penyaluran untuk klaim ini sudah diunggah.');
        }

        return view('distributions.create', compact('claim'));
    }

    public function store(Request $request, Claim $claim): RedirectResponse
    {
        $this->authorizeClaim($claim);

        if ($claim->distribution()->exists()) {
            return redirect()
                ->route('distributions.show', $claim->distribution)
                ->withErrors(['claim' => 'Bukti penyaluran untuk klaim ini sudah ada.']);
        }

        $validated = $request->validate([
            'tanggal_penyaluran' => ['required', 'date', 'before_or_equal:today'],
            'penerima_akhir' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:1000'],
            'bukti_foto' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $path = $request->file('bukti_foto')->store('distributions', 'public');

        $distribution = Distribution::create([
            'claim_id' => $claim->id,
            'tanggal_penyaluran' => $validated['tanggal_penyaluran'],
            'penerima_akhir' => $validated['penerima_akhir'],
            'catatan' => $validated['catatan'] ?? null,
            'bukti_foto' => $path,
            'status' => Distribution::STATUS_PENDING,
        ]);

        return redirect()
            ->route('distributions.show', $distribution)
            ->with('success', 'Bukti penyaluran berhasil diunggah.');
    }

    public function show(Distribution $distribution): View
    {
        $distribution->load('claim.foodSurplus');
        $this->authorizeClaim($distribution->claim);

        return view('distributions.show', compact('distribution'));
    }

    /**
     * Konfirmasi bahwa penyaluran sudah selesai.
     */
    public function confirm(Distribution $distribution): RedirectResponse
    {
        $distribution->load('claim');
        $this->authorizeClaim($distribution->claim);

        if ($distribution->isCompleted()) {
            return back()->withErrors(['status' => 'Penyaluran ini sudah dikonfirmasi.']);
        }

        $distribution->update(['status' => Distribution::STATUS_COMPLETED]);

        return redirect()
            ->route('distributions.show', $distribution)
            ->with('success', 'Penyaluran dikonfirmasi selesai.');
    }

    public function destroy(Distribution $distribution): RedirectResponse
    {
        $distribution->load('claim');
        $this->authorizeClaim($distribution->claim);

        if ($distribution->isCompleted()) {
            return back()->withErrors(['status' => 'Penyaluran yang sudah selesai tidak dapat dihapus.']);
        }

        Storage::disk('public')->delete($distribution->bukti_foto);
        $distribution->delete();

        return redirect()
            ->route('distributions.index')
            ->with('success', 'Bukti penyaluran dihapus.');
    }

    /**
     * Hanya penerima pemilik klaim (atau admin) yang boleh mengelola penyaluran,
     * dan klaim harus berstatus approved.
     */
    private function authorizeClaim(Claim $claim): void
    {
        $user = auth()->user();
        $isOwner = $claim->penerima_id === $user->id;
        $isAdmin = ($user->role ?? null) === 'admin';

        abort_unless($isOwner || $isAdmin, 403);
        abort_unless($claim->status_klaim === 'approved', 403, 'Klaim belum disetujui.');
    }
}
