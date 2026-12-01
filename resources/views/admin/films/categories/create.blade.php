@extends('layouts.admin')

@section('title', 'Добавить жанр к фильму')
@section('page_title', 'Добавить жанр к фильму: ' . $film->name)

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.films.categories.store', $film) }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="category_id">Жанр / категория</label>
                <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                    <option value="">Выберите жанр</option>
                    @foreach ($availableCategories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-primary">Добавить</button>
            <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-secondary">Назад</a>
        </form>
    </div>
</div>
@endsection