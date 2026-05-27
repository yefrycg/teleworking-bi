<?php

namespace App\Models;

use Database\Factories\EncuestaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Encuesta extends Model
{
    /** @use HasFactory<EncuestaFactory> */
    use HasFactory;

    protected $table = 'encuestas';

    protected $fillable = ['token', 'ip_address', 'user_agent'];

    public function respuestas()
    {
        return $this->hasOne(Respuesta::class);
    }
}
