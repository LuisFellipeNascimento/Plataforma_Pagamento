<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentRequest extends Model
{
    protected $fillable = [
        'user_id', 'amount', 'currency', 'amount_in_eur', 
        'exchange_rate', 'exchange_rate_source', 
        'exchange_rate_timestamp', 'status', 'reason'
    ];

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }
}
