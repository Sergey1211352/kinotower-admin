@extends('layouts.admin')

@section('title', 'Жанры фильма: ' . $film->name)
@section('page_title', 'Жанры фильма: ' . $film->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.films.categories.create', $film) }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Добавить жанр к фильму
    </a>
    <a href="{{ route('admin.films.index') }}" class="btn btn-secondary">К списку фильмов</a>
</div>

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Жанр / категория</th>
                    <th class="text-right">Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($film->categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td class="text-right">
                            <form action="{{ route('admin.films.categories.destroy', [$film, $category]) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить жанр у фильма?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted">У фильма пока нет привязанных жанров</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection