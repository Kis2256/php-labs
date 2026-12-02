@extends('layouts.app')

@section('title', 'Кабінет адміністратора')

@section('content')
    <div class="container">
        <h1 class="page-title">Кабінет <span>адміністратора</span></h1>

        @include('cabinet._profile')

        <div class="categories" style="margin-bottom: 24px;">
            <div class="card">
                <h3>{{ $users }}</h3>
                <p>Користувачів у системі</p>
                <a href="{{ route('users.index') }}" class="btn btn-light btn-sm">Керувати ролями</a>
            </div>
            <div class="card">
                <h3>{{ $posts }}</h3>
                <p>Записів у блозі</p>
                <a href="{{ route('blog.admin') }}" class="btn btn-light btn-sm">Керування блогом</a>
            </div>
            <div class="card">
                <h3>{{ $orders }}</h3>
                <p>Заявок на друк, з них нових: {{ $newOrders }}</p>
                <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm">Усі заявки</a>
            </div>
        </div>

        <h2 style="margin-bottom: 12px;">Користувачі за ролями</h2>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Роль</th>
                    <th>Дозволи</th>
                    <th>Користувачів</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $role)
                    <tr>
                        <td><span class="tag">{{ $role->name }}</span></td>
                        <td>{{ $role->permissions->pluck('name')->implode(', ') }}</td>
                        <td>{{ $role->users_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection