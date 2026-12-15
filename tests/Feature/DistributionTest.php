<?php

namespace Tests\Feature;

use App\Models\Claim;
use App\Models\Distribution;
use App\Models\FoodSurplus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DistributionTest extends TestCase
{
    use RefreshDatabase;

    private function makeClaim(User $penerima, string $status = 'approved'): Claim
    {
        $surplus = FoodSurplus::create([
            'title' => 'Roti Tawar',
            'description' => 'Sisa produksi',
            'quantity' => 10,
            'unit' => 'porsi',
            'expired_at' => now()->addDay()->toDateString(),
            'location' => 'Jakarta',
            'status' => 'available',
        ]);

        return Claim::create([
            'food_surplus_id' => $surplus->id,
            'penerima_id' => $penerima->id,
            'jumlah_klaim' => 2,
            'status_klaim' => $status,
            'tanggal_klaim' => now(),
        ]);
    }

    public function test_penerima_can_upload_proof_for_approved_claim(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $claim = $this->makeClaim($user);

        $response = $this->actingAs($user)->post(route('distributions.store', $claim), [
            'tanggal_penyaluran' => now()->toDateString(),
            'penerima_akhir' => 'Panti Asuhan Harapan',
            'bukti_foto' => UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $distribution = Distribution::first();
        $response->assertRedirect(route('distributions.show', $distribution));
        $this->assertSame($claim->id, $distribution->claim_id);
        Storage::disk('public')->assertExists($distribution->bukti_foto);
    }

    public function test_cannot_upload_proof_for_unapproved_claim(): void
    {
        $user = User::factory()->create();
        $claim = $this->makeClaim($user, 'pending');

        $this->actingAs($user)
            ->get(route('distributions.create', $claim))
            ->assertForbidden();
    }

    public function test_other_user_cannot_access_distribution(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $claim = $this->makeClaim($owner);
        $distribution = Distribution::factory()->create(['claim_id' => $claim->id]);

        $this->actingAs($other)
            ->get(route('distributions.show', $distribution))
            ->assertForbidden();
    }

    public function test_owner_can_confirm_distribution(): void
    {
        $user = User::factory()->create();
        $claim = $this->makeClaim($user);
        $distribution = Distribution::factory()->create(['claim_id' => $claim->id]);

        $this->actingAs($user)
            ->patch(route('distributions.confirm', $distribution))
            ->assertRedirect(route('distributions.show', $distribution));

        $this->assertTrue($distribution->fresh()->isCompleted());
    }
}
