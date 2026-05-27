<?php

namespace Database\Factories;

use App\Models\Respuesta;
use Illuminate\Database\Eloquent\Factories\Factory;

class RespuestaFactory extends Factory
{
    protected $model = Respuesta::class;

    private function correlatedValue(float $baseMean, float $correlationOffset, int $min = 1, int $max = 5): int
    {
        $val = round($baseMean + $correlationOffset + $this->faker->randomFloat(1, -0.8, 0.8));

        return max($min, min($max, $val));
    }

    public function definition(): array
    {
        $edad = $this->faker->numberBetween(22, 65);
        $genero = $this->faker->randomElement(['Masculino', 'Masculino', 'Femenino', 'Femenino', 'Femenino', 'No binario']);
        $tipoEmpleo = $this->faker->randomElement(['Tiempo completo', 'Tiempo completo', 'Tiempo completo', 'Medio tiempo', 'Freelance', 'Contrato temporal']);

        $modalidad = $this->faker->randomElement(['Completo', 'Completo', 'Híbrido', 'Híbrido', 'Parcial']);
        $tiempoRemotoMap = ['Completo' => ['Más de 3 años', '2-3 años', '1-2 años'], 'Híbrido' => ['1-2 años', '6-12 meses', 'Menos de 6 meses'], 'Parcial' => ['6-12 meses', 'Menos de 6 meses']];

        $modalidadTeletrabajo = $modalidad;
        $tiempoRemoto = $this->faker->randomElement($tiempoRemotoMap[$modalidad] ?? ['1-2 años']);

        $horasTrabajo = $this->faker->randomElement([6, 7, 8, 8, 8, 9, 9, 10, 10, 11, 12]);
        $horasPantalla = min(16, $horasTrabajo + $this->faker->randomElement([0, 0, 1, 1, 2, 2, 3]));

        $pausasActivas = $horasTrabajo > 9
            ? $this->faker->randomElement([1, 1, 1, 2, 2, 3])
            : $this->faker->randomElement([2, 2, 3, 3, 4, 4, 5]);

        $trabajoSinPausas = $horasTrabajo > 9
            ? $this->faker->randomElement([3, 4, 4, 5, 5])
            : $this->faker->randomElement([1, 1, 2, 2, 2, 3, 3]);

        $espacioAdecuado = $this->faker->randomElement([2, 3, 3, 4, 4, 4, 5]);
        $herramientasTecnologicas = $this->faker->randomElement([2, 3, 3, 4, 4, 5]);
        $fallasTecnicas = $this->faker->randomElement([1, 1, 1, 2, 2, 2, 3, 4]);

        $ergonomia = $this->faker->randomElement([1, 2, 2, 3, 3, 3, 4, 4, 5]);
        $posturaCorporal = $this->correlatedValue(3, ($ergonomia - 3) * 0.4);
        $cargaLaboral = $horasTrabajo > 9
            ? $this->faker->randomElement([3, 4, 4, 5])
            : $this->faker->randomElement([1, 2, 2, 3, 3, 3, 4]);

        $claridadHorarios = $this->faker->randomElement([2, 3, 3, 4, 4, 4, 5]);
        $comunicacion = $this->faker->randomElement([2, 3, 3, 4, 4, 5]);
        $ruido = $this->faker->randomElement([1, 1, 2, 2, 2, 3, 3, 4, 5]);
        $iluminacion = $this->faker->randomElement([2, 2, 3, 3, 4, 4, 5]);

        $interferenciaVida = $horasTrabajo > 9
            ? $this->faker->randomElement([3, 4, 4, 5])
            : $this->faker->randomElement([1, 1, 2, 2, 3, 3]);

        $equilibrioVidaTrabajo = $horasTrabajo > 9
            ? $this->faker->randomElement([1, 1, 2, 2, 3])
            : $this->faker->randomElement([2, 3, 3, 4, 4, 5]);

        $dolorCuelloEspalda = $this->correlatedValue(2.5, (6 - $ergonomia) * 0.3, 1, 5);
        $molestiasMusculares = $this->correlatedValue(2.5, (6 - $ergonomia) * 0.2 + (6 - $pausasActivas) * 0.15);
        $fatigaVisual = $this->correlatedValue(2.8, $horasPantalla * 0.12);
        $doloresCabeza = $this->correlatedValue(2.2, $horasPantalla * 0.08 + $ruido * 0.1);
        $cansancioFisico = $horasTrabajo > 9
            ? $this->faker->randomElement([3, 4, 4, 5])
            : $this->faker->randomElement([1, 2, 2, 3, 3]);

        $sedentarismo = $this->correlatedValue(3, (6 - $pausasActivas) * 0.3 - $this->faker->randomElement([0, 0, 0, 0.5, 1]));
        $actividadFisica = 6 - $sedentarismo;
        $actividadFisica = max(1, min(5, $actividadFisica + $this->faker->randomElement([-1, 0, 0, 0, 1])));

        $calidadSueno = $this->correlatedValue(3, (6 - $estres = 0) * 0.0, 1, 5);
        $estres = $horasTrabajo > 9
            ? $this->faker->randomElement([3, 3, 4, 4, 5])
            : $this->faker->randomElement([1, 1, 2, 2, 2, 3, 3, 4]);
        $calidadSueno = $this->correlatedValue(3.2, (6 - $estres) * 0.25, 1, 5);

        $ansiedad = $this->correlatedValue(2.5, ($estres - 2.5) * 0.5 + (6 - $equilibrioVidaTrabajo) * 0.2, 1, 5);
        $aislamientoSocial = $modalidad === 'Completo'
            ? $this->faker->randomElement([2, 2, 3, 3, 4, 4])
            : $this->faker->randomElement([1, 1, 2, 2, 2, 3]);

        $agotamientoEmocional = $this->correlatedValue(2.5, ($horasTrabajo - 7) * 0.15 + (6 - $equilibrioVidaTrabajo) * 0.2, 1, 5);
        $dificultadDesconexion = $modalidad === 'Completo'
            ? $this->faker->randomElement([2, 3, 3, 4, 4])
            : $this->faker->randomElement([1, 1, 2, 2, 3]);

        $satisfaccionLaboral = $this->correlatedValue(3.5, ($equilibrioVidaTrabajo - 3) * 0.3 - ($estres - 3) * 0.2, 1, 5);
        $calidadVida = $this->correlatedValue(3.5, ($equilibrioVidaTrabajo - 3) * 0.25 + ($satisfaccionLaboral - 3) * 0.2 - ($estres - 3) * 0.15, 1, 5);

        return [
            'edad' => $edad,
            'genero' => $genero,
            'tipo_empleo' => $tipoEmpleo,
            'modalidad_teletrabajo' => $modalidadTeletrabajo,
            'tiempo_remoto' => $tiempoRemoto,
            'horas_trabajo' => $horasTrabajo,
            'horas_pantalla' => $horasPantalla,
            'pausas_activas' => (string) $pausasActivas,
            'trabajo_sin_pausas' => (string) $trabajoSinPausas,
            'espacio_adecuado' => (string) $espacioAdecuado,
            'herramientas_tecnologicas' => (string) $herramientasTecnologicas,
            'fallas_tecnicas' => (string) $fallasTecnicas,
            'ergonomia' => (string) $ergonomia,
            'postura_corporal' => (string) $posturaCorporal,
            'carga_laboral' => (string) $cargaLaboral,
            'claridad_horarios' => (string) $claridadHorarios,
            'comunicacion' => (string) $comunicacion,
            'ruido' => (string) $ruido,
            'iluminacion' => (string) $iluminacion,
            'interferencia_trabajo_vida' => (string) $interferenciaVida,
            'equilibrio_vida_trabajo' => (string) $equilibrioVidaTrabajo,
            'dolor_cuello_espalda' => (string) $dolorCuelloEspalda,
            'molestias_musculares' => (string) $molestiasMusculares,
            'fatiga_visual' => (string) $fatigaVisual,
            'dolores_cabeza' => (string) $doloresCabeza,
            'cansancio_fisico' => (string) $cansancioFisico,
            'sedentarismo' => (string) $sedentarismo,
            'actividad_fisica' => (string) $actividadFisica,
            'calidad_sueno' => (string) $calidadSueno,
            'estres' => (string) $estres,
            'ansiedad' => (string) $ansiedad,
            'aislamiento_social' => (string) $aislamientoSocial,
            'agotamiento_emocional' => (string) $agotamientoEmocional,
            'dificultad_desconexion' => (string) $dificultadDesconexion,
            'satisfaccion_laboral' => (string) $satisfaccionLaboral,
            'calidad_vida' => (string) $calidadVida,
        ];
    }
}
