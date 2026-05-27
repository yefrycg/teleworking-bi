<?php

namespace App\Services;

use App\Models\Encuesta;
use App\Models\Respuesta;
use Illuminate\Support\Str;

class EncuestaService
{
    public function iniciarEncuesta(): Encuesta
    {
        return Encuesta::create([
            'token' => Str::random(40),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function guardarRespuestas(Encuesta $encuesta, array $data): Respuesta
    {
        return Respuesta::updateOrCreate(
            ['encuesta_id' => $encuesta->id],
            $data
        );
    }

    public function yaRespondio(string $token): bool
    {
        $encuesta = Encuesta::where('token', $token)->first();
        if (! $encuesta) {
            return false;
        }

        return $encuesta->respuestas()->exists();
    }

    public function obtenerEncuesta(string $token): ?Encuesta
    {
        return Encuesta::where('token', $token)->with('respuestas')->first();
    }

    public function getEstadisticas(): array
    {
        $total = Encuesta::count();
        $completadas = Respuesta::count();

        return [
            'total' => $total,
            'completadas' => $completadas,
            'tasa_completitud' => $total > 0 ? round(($completadas / $total) * 100, 1) : 0,
        ];
    }
}
