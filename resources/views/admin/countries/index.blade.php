@extends('layouts.admin')

@section('title', 'Страны')
@section('page_title', 'Страны')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.countries.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Добавить страну
    </a>
</div>

<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Фильмов</th>
                    <th class="text-right">Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($countries as $country)
                    <tr>
                        <td>{{ $country->id }}</td>
                        <td>{{ $country->name }}</td>
                        <td>{{ $country->films_count }}</td>
                        <td class="text-right">
                            <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.countries.destroy', $country) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить страну?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Стран нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection