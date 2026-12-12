<?php

namespace Tests\Feature;

use App\Models\DataPetugas;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PetugasStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_deactivated_petugas_cannot_log_in(): void
    {
        $petugas = DataPetugas::create([
            'nama' => 'Petugas',
            'email' => 'petugas@example.com',
            'password' => Hash::make('password'),
            'status' => 'aktif',
        ]);

        $this->post(route('petugas.status', $petugas->id), [
            'status' => 'nonaktif',
        ])->assertRedirect();

        $this->assertDatabaseHas('data_petugas', [
            'id' => $petugas->id,
            'status' => 'nonaktif',
        ]);

        $this->from('/loginPetugas')
            ->post(route('loginPetugas.post'), [
                'email' => 'petugas@example.com',
                'password' => 'password',
            ])
            ->assertRedirect('/loginPetugas')
            ->assertSessionHasErrors('email');
    }
}
