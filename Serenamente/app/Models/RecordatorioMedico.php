<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RecordatorioMedico extends Model
{
    use HasFactory;

    protected $table = 'recordatorios_medicos';

    protected $fillable = [
        'user_id',
        'titulo',
        'descripcion',
        'fecha',
        'hora',
        'tipo',
        'enviado',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
