<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CurrencySync extends Command
{
    protected $signature = 'currency:sync';
    protected $description = 'Fetch current EUR and RUB rates to USD';

    public function handle(): int
    {
        $response = Http::get('https://open.er-api.com/v6/latest/USD');

        if ($response->failed()) {
            $this->error('Currency API is unavailable');

            return Command::FAILURE;
        }

        $rates = $response->json('rates');

        $eur = $rates['EUR'] ?? 'N/A';
        $rub = $rates['RUB'] ?? 'N/A';

        $this->info("EUR/USD: {$eur}");
        $this->info("RUB/USD: {$rub}");

        return Command::SUCCESS;
    }
}
