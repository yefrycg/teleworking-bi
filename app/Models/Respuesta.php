<?php

namespace App\Models;

use Database\Factories\RespuestaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Respuesta extends Model
{
    /** @use HasFactory<RespuestaFactory> */
    use HasFactory;

    protected $table = 'respuestas';

    protected $fillable = [
        'encuesta_id',
        'edad', 'genero', 'tipo_empleo', 'modalidad_teletrabajo', 'tiempo_remoto',
        'horas_trabajo', 'horas_pantalla', 'pausas_activas', 'trabajo_sin_pausas',
        'espacio_adecuado', 'herramientas_tecnologicas', 'fallas_tecnicas',
        'ergonomia', 'postura_corporal', 'carga_laboral', 'claridad_horarios',
        'comunicacion', 'ruido', 'iluminacion', 'interferencia_trabajo_vida',
        'equilibrio_vida_trabajo',
        'dolor_cuello_espalda', 'molestias_musculares', 'fatiga_visual',
        'dolores_cabeza', 'cansancio_fisico', 'sedentarismo', 'actividad_fisica',
        'calidad_sueno',
        'estres', 'ansiedad', 'aislamiento_social', 'agotamiento_emocional',
        'dificultad_desconexion', 'satisfaccion_laboral', 'calidad_vida',
    ];

    public function encuesta()
    {
        return $this->belongsTo(Encuesta::class);
    }
}
