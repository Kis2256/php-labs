<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Printer;
use App\Models\PrintOrder;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class CabinetController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->hasRole('admin')) {
            return view('cabinet.admin', [
                'user' => $user,
                'users' => User::count(),
                'roles' => Role::with('permissions')->withCount('users')->orderBy('name')->get(),
                'posts' => Blog::count(),
                'orders' => PrintOrder::count(),
                'newOrders' => PrintOrder::where('status', 'new')->count(),
            ]);
        }

        if ($user->hasRole('manager')) {
            return view('cabinet.manager', [
                'user' => $user,
                'newOrders' => PrintOrder::where('status', 'new')->count(),
                'orders' => PrintOrder::query()->whereIn('status', ['new', 'in_work'])->latest()->limit(10)->get(),
                'lowStock' => Printer::query()->where('quantity', '<=', 2)->orderBy('quantity')->get(),
            ]);
        }

        if ($user->hasRole('author')) {
            return view('cabinet.author', [
                'user' => $user,
                'own' => Blog::query()
                    ->with('category')
                    ->where('user_id', $user->id)
                    ->orderByDesc('dt_created')
                    ->get(),
            ]);
        }

        if ($user->hasRole('customer')) {
            return view('cabinet.customer', [
                'user' => $user,
                'orders' => PrintOrder::query()
                    ->where('user_id', $user->id)
                    ->latest()
                    ->get(),
            ]);
        }

        abort(403, 'Вам ще не призначено жодної ролі.');
    }
}