<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewFilmController extends Controller
{
    public function index(?Film $film = null): View
    {
        $query = Review::with(['film', 'user'])->orderByDesc('id');

        if ($film) {
            $query->where('film_id', $film->id);
        }

        $reviews = $query->get();

        return view('admin.reviews.index', compact('reviews', 'film'));
    }

    public function approved(Review $review): RedirectResponse
    {
        $review->update([
            'is_approved' => 1,
        ]);

        return back()->with('success', 'Отзыв одобрен.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', 'Отзыв удалён.');
    }
}