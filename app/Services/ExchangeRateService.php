<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class ExchangeRateService
{
    protected string $baseUrl = 'https://api.exchangerate-api.com/v4/latest/EUR';

    /**
     * Busca a lista de códigos de moedas disponíveis na API.
     */
    public function getAvailableCurrencies(): array
    {
        $response = Http::get($this->baseUrl);

        if ($response->failed()) {
            return ['BRL', 'USD', 'EUR', 'GBP', 'JPY']; // Fallback básico
        }

        $data = $response->json();
        $currencies = array_keys($data['rates'] ?? []);
        sort($currencies); // Ordena alfabeticamente para o select

        return $currencies;
    }

    public function getRateFor(string $currency): array
    {
        $response = Http::get($this->baseUrl);

        if ($response->failed()) {
            throw new Exception("Falha ao buscar taxas de câmbio.");
        }

        $data = $response->json();
        $rate = $data['rates'][strtoupper($currency)] ?? null;

        if (!$rate) throw new Exception("Moeda não suportada.");

        return [
            'rate' => $rate,
            'source' => 'ExchangeRate-API',
            'timestamp' => now(),
        ];
    }
}
