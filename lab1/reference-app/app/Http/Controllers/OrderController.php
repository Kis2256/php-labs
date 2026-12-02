<?php

namespace App\Http\Controllers;

use App\Models\PrintOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', PrintOrder::class);

        $status = $request->validate([
            'status' => ['nullable', Rule::in(array_keys(PrintOrder::STATUSES))],
        ])['status'] ?? null;

        $orders = PrintOrder::query()
            ->with('user')
            ->when($status, fn ($query, $value) => $query->where('status', $value))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', [
            'orders' => $orders,
            'statuses' => PrintOrder::STATUSES,
            'status' => $status,
        ]);
    }

    public function show(PrintOrder $order)
    {
        Gate::authorize('view', $order);

        $order->load('user');

        return view('orders.show', [
            'order' => $order,
            'statuses' => PrintOrder::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, PrintOrder $order)
    {
        Gate::authorize('update', $order);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(PrintOrder::STATUSES))],
        ]);

        $order->update($data);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Статус заявки змінено.');
    }

    public function cancel(PrintOrder $order)
    {
        Gate::authorize('cancel', $order);

        $order->update(['status' => 'cancelled']);

        return redirect()
            ->route('cabinet')
            ->with('success', 'Заявку скасовано.');
    }
}