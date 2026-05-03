<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AhpMatriks extends Model
{
    protected $table = 'ahp_matriks';

    protected $fillable = ['kriteria_id_1', 'kriteria_id_2', 'nilai'];

    protected function casts(): array
    {
        return ['nilai' => 'float'];
    }
}
