<?php

namespace Database\Seeders;

use App\Models\PrintOrder;
use App\Models\User;
use Illuminate\Database\Seeder;

class PrintOrderSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'customer.lab9@example.test')->firstOrFail();
        $other = User::where('email', 'other.lab9@example.test')->firstOrFail();

        $orders = [
            [$customer, 'print_model', 'Потрібно надрукувати 4 кронштейни з PETG за моїм STL-файлом.', 'new'],
            [$customer, 'materials', 'Який пластик обрати для деталей, що стоять біля батареї?', 'done'],
            [$other, 'choose_printer', 'Допоможіть підібрати принтер для друку мініатюр смолою.', 'new'],
        ];

        foreach ($orders as [$user, $topic, $message, $status]) {
            PrintOrder::firstOrCreate(
                ['user_id' => $user->id, 'message' => $message],
                ['name' => $user->name, 'email' => $user->email, 'topic' => $topic, 'status' => $status],
            );
        }
    }
}