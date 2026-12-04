<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Collection extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'img',
    ];

    /**
     * Todos os cortinados/artigos pertencentes a esta coleção (relação 1 para muitos).
     */
    public function curtains(): HasMany
    {
        return $this->hasMany(Curtain::class, 'collection_id', 'id');
    }
}
