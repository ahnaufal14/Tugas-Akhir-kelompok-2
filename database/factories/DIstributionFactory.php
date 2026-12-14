<?php

namespace Database\Factories;

use App\Models\Distribution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Distribution>
 */
class DistributionFactory extends Factory
{
    protected $model = Distribution::class;

    public function definition(): array
    {
        return [
            // claim_id wajib diberikan saat memakai factory: Distribution::factory()->create(['claim_id' => $claim->id])
            'tanggal_penyaluran' => fake()->dateTimeBetween('-7 days', 'now')->format('Y-m-d'),
            'bukti_foto' => 'distributions/contoh.jpg',
            'penerima_akhir' => fake()->name(),
            'catatan' => fake()->optional()->sentence(),
            'status' => Distribution::STATUS_PENDING,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn () => ['status' => Distribution::STATUS_COMPLETED]);
    }
}
