@extends('layouts.admin')

@section('title', 'Редактирование фильма')
@section('page_title', 'Редактировать фильм')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.films.update', $film) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Название</label>
                <input type="text" name="name" id="name" value="{{ old('name', $film->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-4 form-group">
                    <label for="country_id">Страна</label>
                    <select name="country_id" id="country_id" class="form-control @error('country_id') is-invalid @enderror" required>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @selected(old('country_id', $film->country_id) == $country->id)>{{ $country->name }}</option>
                        @endforeach
                    </select>
                    @error('country_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3 form-group">
                    <label for="year_of_issue">Год выпуска</label>
                    <input type="number" name="year_of_issue" id="year_of_issue" value="{{ old('year_of_issue', $film->year_of_issue) }}" class="form-control @error('year_of_issue') is-invalid @enderror" required>
                    @error('year_of_issue')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-3 form-group">
                    <label for="duration">Длительность (мин)</label>
                    <input type="number" name="duration" id="duration" value="{{ old('duration', $film->duration) }}" class="form-control @error('duration') is-invalid @enderror" required>
                    @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-2 form-group">
                    <label for="age">Возраст (0–21)</label>
                    <input type="number" name="age" id="age" value="{{ old('age', $film->age) }}" class="form-control @error('age') is-invalid @enderror" required>
                    @error('age')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-group">
                <label for="link_video">Ссылка на видео *</label>
                <input type="text" name="link_video" id="link_video" value="{{ old('link_video', $film->link_video) }}" class="form-control @error('link_video') is-invalid @enderror" required>
                @error('link_video')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="link_img">Ссылка на постер</label>
                <input type="text" name="link_img" id="link_img" value="{{ old('link_img', $film->link_img) }}" class="form-control @error('link_img') is-invalid @enderror">
                @error('link_img')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label for="link_kinopoisk">Ссылка на Кинопоиск</label>
                <input type="text" name="link_kinopoisk" id="link_kinopoisk" value="{{ old('link_kinopoisk', $film->link_kinopoisk) }}" class="form-control @error('link_kinopoisk') is-invalid @enderror">
                @error('link_kinopoisk')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Жанры / категории</label>
                <div class="row">
                    @foreach ($categories as $category)
                        <div class="col-md-3">
                            <div class="form-check">
                                <input type="checkbox" name="categories[]" value="{{ $category->id }}" id="cat_{{ $category->id }}" class="form-check-input" @checked(in_array($category->id, old('categories', $selectedCategories)))>
                                <label for="cat_{{ $category->id }}" class="form-check-label">{{ $category->name }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Обновить</button>
            <a href="{{ route('admin.films.index') }}" class="btn btn-secondary">Назад</a>
        </form>
    </div>
</div>
@endsection