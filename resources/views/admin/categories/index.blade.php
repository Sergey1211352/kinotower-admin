@extends('layouts.admin')

@section('title', 'Фильмы')
@section('page_title', 'Фильмы')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.films.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Добавить фильм
    </a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('admin.films.index') }}" method="GET" class="row align-items-end">
            <div class="col-md-4 form-group mb-md-0">
                <label for="country_id">Страна</label>
                <select name="country_id" id="country_id" class="form-control">
                    <option value="">Все страны</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected(request('country_id') == $country->id)>{{ $country->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 form-group mb-md-0">
                <label for="category_id">Жанр / категория</label>
                <select name="category_id" id="category_id" class="form-control">
                    <option value="">Все жанры</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <button type="submit" class="btn btn-info">Фильтровать</button>
                <a href="{{ route('admin.films.index') }}" class="btn btn-secondary">Сбросить</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Страна</th>
                    <th>Год</th>
                    <th>Длительность</th>
                    <th>Возраст</th>
                    <th>Жанры</th>
                    <th class="text-right">Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($films as $film)
                    <tr>
                        <td>{{ $film->id }}</td>
                        <td>{{ $film->name }}</td>
                        <td>{{ $film->country->name ?? '—' }}</td>
                        <td>{{ $film->year_of_issue }}</td>
                        <td>{{ $film->duration }} мин</td>
                        <td>{{ $film->age }}+</td>
                        <td>{{ $film->categories->pluck('name')->join(', ') ?: '—' }}</td>
                        <td class="text-right text-nowrap">
                            <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-sm btn-info" title="Жанры фильма"><i class="fas fa-tags"></i></a>
                            <a href="{{ route('admin.films.reviews.index', $film) }}" class="btn btn-sm btn-secondary" title="Отзывы"><i class="fas fa-comments"></i></a>
                            <a href="{{ route('admin.films.ratings.index', $film) }}" class="btn btn-sm btn-dark" title="Оценки"><i class="fas fa-star"></i></a>
                            <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-sm btn-warning" title="Редактировать"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.films.destroy', $film) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить фильм?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Удалить"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">Фильмов нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($films->hasPages())
        <div class="card-footer clearfix">
            {{ $films->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>
@endsection