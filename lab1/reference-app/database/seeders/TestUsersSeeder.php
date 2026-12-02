<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestUsersSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['admin.lab9@example.test', 'Олена Адміністратор', 'admin'],
            ['manager.lab9@example.test', 'Марко Менеджер', 'manager'],
            ['author.lab9@example.test', 'Богдан Автор', 'author'],
            ['other.lab9@example.test', 'Інший автор', 'author'],
            ['customer.lab9@example.test', 'Ірина Покупець', 'customer'],
        ];

        foreach ($accounts as [$email, $name, $role]) {
            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => 'Lab9-Temporary!'],
            );

            $user->syncRoles([$role]);
        }

        User::doesntHave('roles')->get()->each(fn (User $user) => $user->assignRole('customer'));

        $author = User::where('email', 'author.lab9@example.test')->first();
        $other = User::where('email', 'other.lab9@example.test')->first();

        Blog::query()->orderBy('blog_id')->limit(4)->get()->each(function (Blog $blog, int $i) use ($author, $other) {
            $blog->user_id = $i % 2 === 0 ? $author->id : $other->id;
            $blog->save();
        });
    }
}