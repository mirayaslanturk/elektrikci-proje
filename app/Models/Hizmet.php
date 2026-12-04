<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Hizmet extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'hizmetler';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'baslik',
        'kisa_aciklama',
        'ikon',
        'aktif_mi',
        'sira',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'aktif_mi' => 'boolean',
            'sira' => 'integer',
        ];
    }

    /**
     * Scope a query to order services by display order.
     */
    public function scopeSirali(Builder $query): Builder
    {
        return $query->orderBy('sira')->orderByDesc('id');
    }
}
