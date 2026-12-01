<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::with(['film', 'user'])->orderByDesc('id')->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function toggleApprove(Review $review): RedirectResponse
    {
        $review->update([
            'is_approved' => !$review->is_approved,
        ]);

        return redirect()->route('admin.reviews.index')->with('success', 'Статус отзыва обновлён.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'Отзыв удалён.');
    }
}