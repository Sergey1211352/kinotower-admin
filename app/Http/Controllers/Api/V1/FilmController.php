<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Film;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class FilmController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $page = max(1, (int) $request->input('page', 1));
        $requestedSize = max(1, (int) $request->input('size', 10));
        $sortBy = in_array($request->input('sortBy'), ['name', 'year', 'rating'], true)
            ? $request->input('sortBy')
            : 'name';
        $sortDir = in_array(strtolower((string) $request->input('sortDir', 'asc')), ['asc', 'desc'], true)
            ? strtolower((string) $request->input('sortDir', 'asc'))
            : 'asc';

        $query = Film::query()
            ->with(['country', 'categories'])
            ->withAvg('ratings', 'ball')
            ->withCount('reviews');

        if ($request->filled('category') && (int) $request->input('category') > 0) {
            $categoryId = (int) $request->input('category');
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $categoryId));
        }

        if ($request->filled('country') && (int) $request->input('country') > 0) {
            $query->where('country_id', (int) $request->input('country'));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where('name', 'like', '%' . $search . '%');
        }

        match ($sortBy) {
            'year' => $query->orderBy('year_of_issue', $sortDir),
            'rating' => $query->orderBy('ratings_avg_ball', $sortDir),
            default => $query->orderBy('name', $sortDir),
        };

        $total = (clone $query)->count();
        $films = $query->forPage($page, $requestedSize)->get();

        return response()->json([
            'page' => $page,
            'size' => $films->count(),
            'total' => $total,
            'films' => $films->map(fn (Film $film) => $this->formatFilm($film))->values(),
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $film = Film::with(['country', 'categories'])
            ->withAvg('ratings', 'ball')
            ->withCount('reviews')
            ->find($id);

        if (!$film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        return response()->json($this->formatFilm($film), 200);
    }

    private function formatFilm(Film $film): array
    {
        return [
            'id' => $film->id,
            'name' => $film->name,
            'duration' => (int) $film->duration,
            'year_of_issue' => (int) $film->year_of_issue,
            'age' => (int) $film->age,
            'link_img' => $film->link_img,
            'link_kinopoisk' => $film->link_kinopoisk,
            'link_video' => $film->link_video,
            'created_at' => $film->created_at
                ? Carbon::parse($film->created_at)->utc()->format('Y-m-d\TH:i:s.000\Z')
                : null,
            'country' => $film->country ? [
                'id' => $film->country->id,
                'name' => $film->country->name,
            ] : null,
            'categories' => $film->categories->map(fn ($cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
            ])->values(),
            'ratingAvg' => $film->ratings_avg_ball !== null ? round((float) $film->ratings_avg_ball, 2) : 0,
            'reviewCount' => (int) ($film->reviews_count ?? 0),
        ];
    }
}