<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Watchlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WatchlistController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $items = Watchlist::with('film')
            ->where('user_id', $request->user()->id)
            ->where('status', 'active')
            ->latest()
            ->get();

        return response()->json(['data' => $items], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'film_id' => ['required', 'integer', 'exists:films,id'],
        ]);

        $userId = $request->user()->id;
        // Hanya film milik sendiri; film pengguna lain dijawab 404 agar datanya tidak bocor.
        $film = Film::where('user_id', $userId)->findOrFail($validated['film_id']);

        // Aturan bisnis 1: Tolak jika film belum rilis (tahun > tahun berjalan)
        if ((int) $film->tahun_rilis > (int) date('Y')) {
            return response()->json([
                'message' => 'Film yang belum dirilis tidak dapat ditambahkan ke Watchlist Prioritas.'
            ], 422);
        }

        // Aturan bisnis 2: Tolak duplikasi film untuk user yang sama
        $exists = Watchlist::where('user_id', $userId)
            ->where('film_id', $film->id)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Film ini sudah berada di dalam Watchlist Prioritas Anda.'
            ], 422);
        }

        // Aturan bisnis 3: Batas maksimal 3 film aktif
        $activeCount = Watchlist::where('user_id', $userId)
            ->where('status', 'active')
            ->count();

        if ($activeCount >= 3) {
            return response()->json([
                'message' => 'Kuota maksimal 3 film aktif dalam Watchlist Prioritas sudah tercapai.'
            ], 422);
        }

        $watchlist = Watchlist::create([
            'user_id' => $userId,
            'film_id' => $film->id,
            'status' => 'active',
        ]);

        return response()->json([
            'message' => 'Film berhasil ditambahkan ke Watchlist Prioritas.',
            'data' => $watchlist,
        ], 201);
    }
}