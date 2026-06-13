<?php

namespace App\Console\Commands;

use App\Models\PaymentRequest;
use Illuminate\Console\Command;

class ExpireOldPayments extends Command
{
    protected $signature = 'payments:expire';
    protected $description = 'Expira solicitações pendentes com mais de 48 horas';

    public function handle()
    {
        $count = PaymentRequest::where('status', 'pending')
            ->where('created_at', '<=', now()->subHours(48))
            ->update(['status' => 'expired']);

        $this->info("{$count} solicitações expiradas.");
    }
}
