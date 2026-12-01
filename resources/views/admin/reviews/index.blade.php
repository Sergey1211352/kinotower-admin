@extends('layouts.admin')

@section('title', 'Отзывы')
@section('page_title', isset($film) ? 'Отзывы к фильму: ' . $film->name : 'Все отзывы')

@section('content')
@if (isset($film))
    <div class="mb-3">
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">Все отзывы</a>
        <a href="{{ route('admin.films.index') }}" class="btn btn-outline-secondary">К фильмам</a>
    </div>
@endif

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фильм</th>
                    <th>Пользователь</th>
                    <th>Текст отзыва</th>
                    <th>Статус</th>
                    <th class="text-right">Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>{{ $review->id }}</td>
                        <td>{{ $review->film->name ?? '—' }}</td>
                        <td>{{ $review->user->fio ?? $review->user->email ?? '—' }}</td>
                        <td>{{ $review->message }}</td>
                        <td>
                            @if ($review->is_approved)
                                <span class="badge badge-success">Одобрен</span>
                            @else
                                <span class="badge badge-warning">Не одобрен</span>
                            @endif
                        </td>
                        <td class="text-right text-nowrap">
                            @if (!$review->is_approved)
                                <form action="{{ route('admin.reviews.approved', $review) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i> Одобрить
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить отзыв?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Отзывов нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection