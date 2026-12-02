@extends('layouts.app')

@section('title', 'Редагування користувача')

@section('content')
    <div class="container">
        <h1 class="page-title">Редагування: <span>{{ $user->name }}</span></h1>

        <div class="white-box" style="max-width: 640px;">
            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Ім’я *</label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" class="@error('name') is-invalid @enderror">
                    @error('name')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Електронна пошта *</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="@error('email') is-invalid @enderror">
                    @error('email')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Ролі користувача</label>
                    @foreach ($roles as $role)
                        <label style="font-weight: 400; display: flex; gap: 8px; align-items: center;">
                            <input type="checkbox" name="roles[]" value="{{ $role }}" style="width: auto;" @checked(in_array($role, old('roles', $selected), true))>
                            {{ $role }}
                        </label>
                    @endforeach
                    @error('roles')
                        <p class="error">{{ $message }}</p>
                    @enderror
                    @error('roles.*')
                        <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn btn-orange">Зберегти</button>
                <a href="{{ route('users.index') }}" class="btn btn-light">Скасувати</a>
            </form>
        </div>
    </div>
@endsection