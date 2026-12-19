<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class WatchlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_fourth_active_watchlist_request_is_rejected_with_422(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $films = [];
        for ($i = 1; $i <= 4; $i++) {
            $films[] = $user->films()->create([
                'judul' => "Film Uji {$i}",
                'sutradara' => 'Sutradara Uji',
                'tahun_rilis' => 2024,
                'genre' => 'Drama',
            ]);
        }

        // 3 permintaan pertama harus sukses (201)
        for ($i = 0; $i < 3; $i++) {
            $this->postJson('/api/watchlist', ['film_id' => $films[$i]->id])
                ->assertCreated();
        }

        // Permintaan ke-4 harus ditolak dengan 422
        $this->postJson('/api/watchlist', ['film_id' => $films[3]->id])
            ->assertUnprocessable();
    }

    public function test_unreleased_future_film_cannot_be_added_to_watchlist(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $futureFilm = $user->films()->create([
            'judul' => 'Film Masa Depan',
            'sutradara' => 'Sutradara Uji',
            'tahun_rilis' => (int) date('Y') + 2,
            'genre' => 'Sci-Fi',
        ]);

        $this->postJson('/api/watchlist', ['film_id' => $futureFilm->id])
            ->assertUnprocessable();
    }

    public function test_duplicate_film_in_watchlist_is_rejected_with_422(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $film = $user->films()->create([
            'judul' => 'Film Duplikat',
            'sutradara' => 'Sutradara Uji',
            'tahun_rilis' => 2023,
            'genre' => 'Action',
        ]);

        $this->postJson('/api/watchlist', ['film_id' => $film->id])
            ->assertCreated();

        $this->postJson('/api/watchlist', ['film_id' => $film->id])
            ->assertUnprocessable();
    }

    public function test_film_owned_by_another_user_cannot_be_added_to_watchlist(): void
    {
        $owner = User::factory()->create();
        $film = $owner->films()->create([
            'judul' => 'Film Milik Orang Lain',
            'sutradara' => 'Sutradara Uji',
            'tahun_rilis' => 2024,
            'genre' => 'Drama',
            'ulasan' => 'Ulasan pribadi',
        ]);

        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/watchlist', ['film_id' => $film->id])->assertNotFound();
        $this->getJson('/api/watchlist')->assertOk()->assertJsonMissing(['ulasan' => 'Ulasan pribadi']);
    }
}
