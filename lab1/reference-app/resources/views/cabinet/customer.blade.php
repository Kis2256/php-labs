@extends('layouts.app')

@section('title', 'Кабінет покупця')

@section('content')
    <div class="container">
        <div class="toolbar">
            <h1 class="page-title">Кабінет <span>покупця</span></h1>
            <a href="{{ route('print.form') }}" class="btn btn-orange">Нова заявка на друк</a>
        </div>

        @include('cabinet._profile')

        <h2 style="margin-bottom: 12px;">Мої заявки ({{ $orders->count() }})</h2>

        <table class="data-table">
            <thead>
                <tr>
                    <th>№</th>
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
                        <td>{{ $order->topic->label() }}</td>
                        <td><span class="tag">{{ $order->statusLabel() }}</span></td>
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-light btn-sm">Переглянути</a>
                                @can('cancel', $order)
                                    <form method="POST" action="{{ route('orders.cancel', $order) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-danger btn-sm">Скасувати</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">У вас ще немає заявок.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection