<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SoporteTecnico extends Model
{
    use HasFactory;

    protected $table = 'soporte_tecnico';

    protected $fillable = [
        'user_id',
        'titulo',
        'descripcion',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
