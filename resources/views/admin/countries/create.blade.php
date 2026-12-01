@extends('layouts.admin')

@section('title', 'Новая страна')
@section('page_title', 'Добавить страну')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.countries.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Название</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a href="{{ route('admin.countries.index') }}" class="btn btn-secondary">Назад</a>
        </form>
    </div>
</div>
@endsection