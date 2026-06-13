<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PaymentRequest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        // Definição de funcionários e moedas (Base EUR conforme ExchangeRateService)
        $data = [
            ['name' => 'John Smith', 'email' => 'john.us@example.com', 'curr' => 'USD', 'amount' => 1500.00, 'rate' => 1.08],
            ['name' => 'Tiago Oliveira', 'email' => 'tiago.br@example.com', 'curr' => 'BRL', 'amount' => 5000.00, 'rate' => 5.45],
            ['name' => 'Jean Dupont', 'email' => 'jean.fr@example.com', 'curr' => 'EUR', 'amount' => 2200.00, 'rate' => 1.00],
            ['name' => 'Akira Tanaka', 'email' => 'akira.jp@example.com', 'curr' => 'JPY', 'amount' => 300000.00, 'rate' => 162.50],
            ['name' => 'Sarah Walker', 'email' => 'sarah.uk@example.com', 'curr' => 'GBP', 'amount' => 1850.00, 'rate' => 0.85],
        ];

        foreach ($data as $item) {
            $user = User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => Hash::make('password123'),
                'is_finance' => false,
            ]);

            // Criamos uma solicitação pendente para cada funcionário para teste
            PaymentRequest::create([
                'user_id' => $user->id,
                'amount' => $item['amount'],
                'currency' => $item['curr'],
                'exchange_rate' => $item['rate'],
                'amount_in_eur' => round($item['amount'] / $item['rate'], 2),
                'exchange_rate_source' => 'Manual Seeder',
                'exchange_rate_timestamp' => now(),
                'status' => 'pending',
            ]);
        }
    }
}
