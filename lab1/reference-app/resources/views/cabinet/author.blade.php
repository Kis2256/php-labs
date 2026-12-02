@extends('layouts.app')

@section('title', 'Кабінет автора')

@section('content')
    <div class="container">
        <div class="toolbar">
            <h1 class="page-title">Кабінет <span>автора</span></h1>
            @can('create', App\Models\Blog::class)
                <a href="{{ route('blog.create') }}" class="btn btn-orange">Додати запис</a>
            @endcan
        </div>

        @include('cabinet._profile')

        <h2 style="margin-bottom: 12px;">Мої записи ({{ $own->count() }})</h2>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Заголовок</th>
                    <th>Категорія</th>
                    <th>Дата</th>
                    <th>Дії</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($own as $blog)
                    <tr>
                        <td><a href="{{ route('blog.show', $blog) }}">{{ $blog->title }}</a></td>
                        <td>{{ $blog->category?->category_name ?? '—' }}</td>
                        <td>{{ $blog->dt_created->format('d.m.Y') }}</td>
                        <td>
                            @can('update', $blog)
                                <a href="{{ route('blog.edit', $blog) }}" class="btn btn-light btn-sm">Редагувати</a>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">Ви ще не створили жодного запису.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection