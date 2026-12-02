<?php

namespace App\Policies;

use App\Models\PrintOrder;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PrintOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('manageOrders');
    }

    public function view(User $user, PrintOrder $order): Response
    {
        if ($user->can('manageOrders')) {
            return Response::allow();
        }

        return $user->can('viewOwnOrders') && $order->user_id === $user->id
            ? Response::allow()
            : Response::deny('Переглядати можна лише власні заявки.');
    }

    public function update(User $user, PrintOrder $order): bool
    {
        return $user->can('manageOrders');
    }

    public function cancel(User $user, PrintOrder $order): Response
    {
        if ($order->user_id !== $user->id) {
            return Response::deny('Скасувати можна лише власну заявку.');
        }

        return $order->status === 'new'
            ? Response::allow()
            : Response::deny('Заявку вже взяли в роботу, скасувати її неможливо.');
    }
}