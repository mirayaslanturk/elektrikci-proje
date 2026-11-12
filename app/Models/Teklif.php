<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teklif extends Model
{
    protected $table = 'teklifler';

    public $timestamps = false;

    protected $fillable = [
        'ad_soyad',
        'telefon',
        'hizmet_turu',
        'detay',
    ];
}
