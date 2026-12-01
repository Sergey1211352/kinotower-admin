@extends('layouts.admin')

@section('title', 'Оценки / Рейтинг')
@section('page_title', isset($film) ? 'Оценки фильма: ' . $film->name : 'Все оценки')

@section('content')
@if (isset($film))
    <div class="mb-3">
        <a href="{{ route('admin.ratings.index') }}" class="btn btn-secondary">Все оценки</a>
        <a href="{{ route('admin.films.index') }}" class="btn btn-outline-secondary">К фильмам</a>
    </div>
@endif

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фильм</th>
                    <th>Пользователь</th>
                    <th>Оценка (ball)</th>
                    <th class="text-right">Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ratings as $rating)
                    <tr>
                        <td>{{ $rating->id }}</td>
                        <td>{{ $rating->film->name ?? '—' }}</td>
                        <td>{{ $rating->user->fio ?? $rating->user->email ?? '—' }}</td>
                        <td><span class="badge badge-primary">{{ $rating->ball }}</span></td>
                        <td class="text-right">
                            <form action="{{ route('admin.ratings.destroy', $rating) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить оценку?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Оценок нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection