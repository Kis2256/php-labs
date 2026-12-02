@extends('layouts.app')

@section('title', 'Користувачі')

@section('content')
    <div class="container">
        <h1 class="page-title">Користувачі <span>системи</span></h1>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <table class="data-table">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Ім’я</th>
                    <th>Електронна пошта</th>
                    <th>Ролі</th>
                    <th>Зареєстровано</th>
                    <th>Дії</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $i => $user)
                    <tr>
                        <td>{{ $users->firstItem() + $i }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @forelse ($user->getRoleNames() as $role)
                                <span class="tag">{{ $role }}</span>
                            @empty
                                —
                            @endforelse
                        </td>
                        <td>{{ $user->created_at?->format('d.m.Y') }}</td>
                        <td>
                            <div class="actions">
                                @can('update', $user)
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-light btn-sm">Редагувати</a>
                                @endcan
                                @can('delete', $user)
                                    <form method="POST" action="{{ route('users.destroy', $user) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Видалити</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Користувачів немає.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $users->links('pagination::default') }}
    </div>
@endsection