<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('respuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('encuesta_id')->constrained()->cascadeOnDelete();

            $table->integer('edad')->nullable();
            $table->string('genero')->nullable();
            $table->string('tipo_empleo')->nullable();
            $table->string('modalidad_teletrabajo')->nullable();
            $table->string('tiempo_remoto')->nullable();

            $table->integer('horas_trabajo')->nullable();
            $table->integer('horas_pantalla')->nullable();
            $table->string('pausas_activas')->nullable();
            $table->string('trabajo_sin_pausas')->nullable();
            $table->string('espacio_adecuado')->nullable();
            $table->string('herramientas_tecnologicas')->nullable();
            $table->string('fallas_tecnicas')->nullable();
            $table->string('ergonomia')->nullable();
            $table->string('postura_corporal')->nullable();
            $table->string('carga_laboral')->nullable();
            $table->string('claridad_horarios')->nullable();
            $table->string('comunicacion')->nullable();
            $table->string('ruido')->nullable();
            $table->string('iluminacion')->nullable();
            $table->string('interferencia_trabajo_vida')->nullable();
            $table->string('equilibrio_vida_trabajo')->nullable();

            $table->string('dolor_cuello_espalda')->nullable();
            $table->string('molestias_musculares')->nullable();
            $table->string('fatiga_visual')->nullable();
            $table->string('dolores_cabeza')->nullable();
            $table->string('cansancio_fisico')->nullable();
            $table->string('sedentarismo')->nullable();
            $table->string('actividad_fisica')->nullable();
            $table->string('calidad_sueno')->nullable();

            $table->string('estres')->nullable();
            $table->string('ansiedad')->nullable();
            $table->string('aislamiento_social')->nullable();
            $table->string('agotamiento_emocional')->nullable();
            $table->string('dificultad_desconexion')->nullable();
            $table->string('satisfaccion_laboral')->nullable();
            $table->string('calidad_vida')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('respuestas');
    }
};
