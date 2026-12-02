@extends('layouts.app')

@section('title', 'Заявка №' . $order->id)

@section('content')
    <div class="container">
        <h1 class="page-title">Заявка <span>№{{ $order->id }}</span></h1>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="white-box" style="max-width: 720px;">
            <p style="line-height: 1.9;">
                Клієнт: {{ $order->name }} ({{ $order->email }})<br>
                Обліковий запис: {{ $order->user?->name ?? 'гість' }}<br>
                Тема: {{ $order->topic->label() }}<br>
                Статус: <span class="tag">{{ $order->statusLabel() }}</span><br>
                Створено: {{ $order->created_at->format('d.m.Y H:i') }}
            </p>
            <p style="margin: 16px 0;">{{ $order->message }}</p>

            @can('update', $order)
                <form method="POST" action="{{ route('orders.status', $order) }}" class="filter">
                    @csrf
                    @method('PATCH')
                    <select name="status">
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-orange btn-sm">Змінити статус</button>
                </form>
            @endcan

            <div class="actions">
                @can('cancel', $order)
                    <form method="POST" action="{{ route('orders.cancel', $order) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-danger btn-sm">Скасувати заявку</button>
                    </form>
                @endcan
                <a href="{{ route('cabinet') }}" class="btn btn-light btn-sm">До кабінету</a>
            </div>
        </div>
    </div>
@endsection