@extends('layouts.admin')

@section('title', 'Редактирование пользователя')
@section('page_title', 'Редактировать пользователя')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="fio">ФИО</label>
                <input type="text" name="fio" id="fio" value="{{ old('fio', $user->fio) }}" class="form-control @error('fio') is-invalid @enderror" required>
                @error('fio')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label for="gender_id">Пол</label>
                    <select name="gender_id" id="gender_id" class="form-control @error('gender_id') is-invalid @enderror" required>
                        @foreach ($genders as $gender)
                            <option value="{{ $gender->id }}" @selected(old('gender_id', $user->gender_id) == $gender->id)>{{ $gender->name }}</option>
                        @endforeach
                    </select>
                    @error('gender_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 form-group">
                    <label for="birthday">Дата рождения</label>
                    <input type="date" name="birthday" id="birthday" value="{{ old('birthday', optional($user->birthday)->format('Y-m-d')) }}" class="form-control @error('birthday') is-invalid @enderror">
                    @error('birthday')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="form-group">
                <label for="password">Новый пароль (оставьте пустым, чтобы не менять)</label>
                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn btn-primary">Обновить</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Назад</a>
        </form>
    </div>
</div>
@endsection