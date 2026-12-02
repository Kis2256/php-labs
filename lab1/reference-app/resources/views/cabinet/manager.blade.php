@extends('layouts.app')

@section('title', 'Кабінет менеджера')

@section('content')
    <div class="container">
        <div class="toolbar">
            <h1 class="page-title">Кабінет <span>менеджера</span></h1>
            <a href="{{ route('orders.index') }}" class="btn btn-orange">Усі заявки</a>
        </div>

        @include('cabinet._profile')

        <h2 style="margin-bottom: 12px;">Заявки в роботі (нових: {{ $newOrders }})</h2>

        <table class="data-table" style="margin-bottom: 30px;">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Клієнт</th>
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
                        <td>{{ $order->name }}</td>
                        <td>{{ $order->topic->label() }}</td>
                        <td><span class="tag">{{ $order->statusLabel() }}</span></td>
                        <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td><a href="{{ route('orders.show', $order) }}" class="btn btn-light btn-sm">Відкрити</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6">Активних заявок немає.</td></tr>
                @endforelse
            </tbody>
        </table>

        <h2 style="margin-bottom: 12px;">Закінчуються на складі (2 шт. і менше)</h2>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Принтер</th>
                    <th>Виробник</th>
                    <th>Кількість</th>
                    <th>Дії</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lowStock as $printer)
                    <tr>
                        <td>{{ $printer->name }}</td>
                        <td>{{ $printer->brand }}</td>
                        <td>{{ $printer->quantity }}</td>
                        <td><a href="{{ route('printers.edit', $printer) }}" class="btn btn-light btn-sm">Редагувати</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4">Усіх принтерів достатньо.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection