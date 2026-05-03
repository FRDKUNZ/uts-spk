<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hasil extends Model
{
    protected $table = 'hasil';

    protected $fillable = ['alternatif_id', 'nilai_s', 'nilai_wp', 'ranking'];

    protected function casts(): array
    {
        return [
            'nilai_s' => 'float',
            'nilai_wp' => 'float',
            'ranking' => 'integer',
        ];
    }

    public function alternatif(): BelongsTo
    {
        return $this->belongsTo(Alternatif::class);
    }
}
