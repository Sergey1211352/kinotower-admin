@extends('layouts.admin')

@section('title', 'Пользователи')
@section('page_title', 'Пользователи')

@section('content')
<div class="card">
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ФИО</th>
                    <th>Email</th>
                    <th>Пол</th>
                    <th>Дата рождения</th>
                    <th>Статус</th>
                    <th class="text-right">Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr class="{{ $user->trashed() ? 'table-secondary text-muted' : '' }}">
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->fio }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->gender->name ?? '—' }}</td>
                        <td>{{ optional($user->birthday)->format('Y-m-d') ?? '—' }}</td>
                        <td>
                            @if ($user->trashed())
                                <span class="badge badge-danger">Удалён</span>
                            @else
                                <span class="badge badge-success">Активен</span>
                            @endif
                        </td>
                        <td class="text-right text-nowrap">
                            @if ($user->trashed())
                                <form action="{{ route('admin.users.restore', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-undo"></i> Восстановить
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить пользователя?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Пользователей нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection