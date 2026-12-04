<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'curtain_id',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'datetime',
        ];
    }

    /**
     * Cliente que efetuou a encomenda.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id', 'id');
    }

    /**
     * Cortinado/artigo adquirido nesta encomenda.
     */
    public function curtain(): BelongsTo
    {
        return $this->belongsTo(Curtain::class, 'curtain_id', 'id');
    }
}
