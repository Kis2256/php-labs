<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $createPost = Permission::findOrCreate('createPost', 'web');
        $updatePost = Permission::findOrCreate('updatePost', 'web');
        $updateOwnPost = Permission::findOrCreate('updateOwnPost', 'web');
        $manageCatalog = Permission::findOrCreate('manageCatalog', 'web');
        $manageOrders = Permission::findOrCreate('manageOrders', 'web');
        $viewOwnOrders = Permission::findOrCreate('viewOwnOrders', 'web');
        $viewStats = Permission::findOrCreate('viewStats', 'web');

        Role::findOrCreate('customer', 'web')->syncPermissions([
            $viewOwnOrders,
        ]);

        Role::findOrCreate('author', 'web')->syncPermissions([
            $createPost,
            $updateOwnPost,
        ]);

        Role::findOrCreate('manager', 'web')->syncPermissions([
            $manageCatalog,
            $manageOrders,
            $viewStats,
        ]);

        Role::findOrCreate('admin', 'web')->syncPermissions([
            $createPost,
            $updatePost,
            $updateOwnPost,
            $manageCatalog,
            $manageOrders,
            $viewOwnOrders,
            $viewStats,
        ]);
    }
}