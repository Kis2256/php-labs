@extends('layouts.app')

@section('title', 'Заявки на друк')

@section('content')
    <div class="container">
        <h1 class="page-title">Заявки <span>на друк</span></h1>

        <form method="GET" action="{{ route('orders.index') }}" class="filter">
            <select name="status">
                <option value="">Усі статуси</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-orange btn-sm">Застосувати</button>
            <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm">Скинути</a>
        </form>

        <table class="data-table">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Клієнт</th>
                    <th>Обліковий запис</th>
                    <th>Тема</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Дії</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->name }}<br><small>{{ $order->email }}</small></td>
                        <td>{{ $order->user?->name ?? 'гість' }}</td>
                        <td>{{ $order->topic->label() }}</td>
                        <td><span class="tag">{{ $order->statusLabel() }}</span></td>
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td><a href="{{ route('orders.show', $order) }}" class="btn btn-light btn-sm">Відкрити</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7">Заявок не знайдено.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $orders->links('pagination::default') }}
    </div>
@endsection