@extends('layouts.admin')

@section('title', 'Редактирование страны')
@section('page_title', 'Редактировать страну')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.countries.update', $country) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="name">Название</label>
                <input type="text" name="name" id="name" value="{{ old('name', $country->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-primary">Обновить</button>
            <a href="{{ route('admin.countries.index') }}" class="btn btn-secondary">Назад</a>
        </form>
    </div>
</div>
@endsection