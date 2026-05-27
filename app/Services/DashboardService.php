<?php

namespace App\Services;

use App\Models\Respuesta;

class DashboardService
{
    public function __construct(
        protected EstadisticaService $estadisticaService
    ) {}

    public function getOverviewData(array $filters = []): array
    {
        return [
            'kpi' => $this->estadisticaService->kpiGenerales($filters),
            'distribucion_genero' => $this->estadisticaService->distribucionGenero($filters),
            'estres_por_horas' => $this->estadisticaService->estresPorHoras($filters),
            'molestias' => $this->estadisticaService->molestiasFisicas($filters),
            'bienestar' => $this->estadisticaService->bienestarEmocional($filters),
            'insights' => $this->estadisticaService->insights($filters),
            'total_encuestas' => Respuesta::count(),
        ];
    }

    public function getCondicionesData(array $filters = []): array
    {
        return [
            'condiciones' => $this->estadisticaService->getCondicionesTeletrabajo($filters),
            'ergonomia' => $this->estadisticaService->frecuencias('ergonomia', $filters),
            'postura' => $this->estadisticaService->frecuencias('postura_corporal', $filters),
            'pausas' => $this->estadisticaService->frecuencias('pausas_activas', $filters),
            'ruido' => $this->estadisticaService->frecuencias('ruido', $filters),
            'iluminacion' => $this->estadisticaService->frecuencias('iluminacion', $filters),
        ];
    }

    public function getSaludFisicaData(array $filters = []): array
    {
        return [
            'molestias' => $this->estadisticaService->molestiasFisicas($filters),
            'sedentarismo' => $this->estadisticaService->frecuencias('sedentarismo', $filters),
            'actividad_fisica' => $this->estadisticaService->frecuencias('actividad_fisica', $filters),
            'calidad_sueno' => $this->estadisticaService->frecuencias('calidad_sueno', $filters),
        ];
    }

    public function getSaludMentalData(array $filters = []): array
    {
        return [
            'bienestar' => $this->estadisticaService->bienestarEmocional($filters),
            'estres' => $this->estadisticaService->frecuencias('estres', $filters),
            'ansiedad' => $this->estadisticaService->frecuencias('ansiedad', $filters),
            'satisfaccion' => $this->estadisticaService->frecuencias('satisfaccion_laboral', $filters),
            'heatmap' => $this->estadisticaService->heatmapData($filters),
        ];
    }

    public function getFilteredData(array $filters): array
    {
        $query = Respuesta::query();

        if (! empty($filters['genero'])) {
            $query->whereIn('genero', (array) $filters['genero']);
        }
        if (! empty($filters['edad_min'])) {
            $query->where('edad', '>=', $filters['edad_min']);
        }
        if (! empty($filters['edad_max'])) {
            $query->where('edad', '<=', $filters['edad_max']);
        }
        if (! empty($filters['tipo_empleo'])) {
            $query->whereIn('tipo_empleo', (array) $filters['tipo_empleo']);
        }
        if (! empty($filters['modalidad'])) {
            $query->whereIn('modalidad_teletrabajo', (array) $filters['modalidad']);
        }
        if (! empty($filters['tiempo_remoto'])) {
            $query->whereIn('tiempo_remoto', (array) $filters['tiempo_remoto']);
        }
        if (! empty($filters['actividad_fisica'])) {
            $query->whereIn('actividad_fisica', (array) $filters['actividad_fisica']);
        }

        $count = $query->count();
        $campos = [
            'horas_trabajo', 'horas_pantalla',
            'dolor_cuello_espalda', 'fatiga_visual',
            'estres', 'satisfaccion_laboral',
            'ergonomia', 'equilibrio_vida_trabajo',
        ];

        $promedios = [];
        foreach ($campos as $campo) {
            $result = $query->clone()->whereNotNull($campo)->selectRaw("AVG({$campo} + 0) as val")->first();
            $promedios[$campo] = $result ? round((float) $result->val, 1) : 0;
        }

        return [
            'count' => $count,
            'promedios' => $promedios,
        ];
    }
}
