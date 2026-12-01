@extends('layouts.admin')

@section('title', 'Фильмы')
@section('page_title', 'Фильмы')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.films.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Добавить фильм
    </a>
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
                    <th>Категории</th>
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
                        <td class="text-right">
                            <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.films.destroy', $film) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить фильм?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">Фильмов нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection