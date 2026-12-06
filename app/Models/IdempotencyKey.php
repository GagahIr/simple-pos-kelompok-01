<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

class IdempotencyKey extends Model
{
    use Prunable;

    protected $fillable = ['user_id', 'key', 'request_hash', 'response_status', 'response_body'];

    /**
     * Key yang lebih tua dari 24 jam sudah tidak berguna untuk memutar ulang response.
     */
    public function prunable(): Builder
    {
        return static::where('created_at', '<', now()->subDay());
    }
}
