<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Curtain extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'fabric',
        'dimensions',
        'color',
        'img',
        'price',
        'owner_id',
        'collection_id',
    ];

    /**
     * Utilizador administrador que criou o artigo.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id', 'id');
    }

    /**
     * Coleção (categoria) à qual este cortinado/artigo pertence.
     */
    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class, 'collection_id', 'id');
    }

    /**
     * Todas as encomendas associadas a este cortinado/artigo.
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'curtain_id', 'id');
    }
}
