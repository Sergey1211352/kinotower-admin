<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RatingFilmController extends Controller
{
    public function index(?Film $film = null): View
    {
        $query = Rating::with(['film', 'user'])->orderByDesc('id');

        if ($film) {
            $query->where('film_id', $film->id);
        }

        $ratings = $query->get();

        return view('admin.ratings.index', compact('ratings', 'film'));
    }

    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete();

        return back()->with('success', 'Оценка удалена.');
    }
}