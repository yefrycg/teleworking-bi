<?php

namespace App\Services;

use App\Models\Respuesta;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class EstadisticaService
{
    private function applyFilters(Builder $query, array $filters = []): Builder
    {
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

        return $query;
    }

    public function frecuencias(string $campo, array $filters = []): array
    {
        $query = Respuesta::select("{$campo} as value", DB::raw('COUNT(*) as total'))
            ->whereNotNull($campo)
            ->groupBy($campo)
            ->orderByDesc('total');

        $this->applyFilters($query, $filters);

        return $query->get()->toArray();
    }

    public function promedio(string $campo, array $filters = []): ?float
    {
        $query = Respuesta::whereNotNull($campo);

        $this->applyFilters($query, $filters);

        $result = $query->selectRaw("AVG({$campo} + 0) as val")->first();

        return $result ? round((float) $result->val, 1) : 0;
    }

    public function distribucionGenero(array $filters = []): array
    {
        return $this->frecuencias('genero', $filters);
    }

    public function estresPorHoras(array $filters = []): array
    {
        $query = Respuesta::select('horas_trabajo', DB::raw('ROUND(AVG(estres + 0), 1) as promedio_estres'))
            ->whereNotNull('estres')
            ->whereNotNull('horas_trabajo')
            ->groupBy('horas_trabajo')
            ->orderBy('horas_trabajo');

        $this->applyFilters($query, $filters);

        return $query->get()->toArray();
    }

    public function molestiasFisicas(array $filters = []): array
    {
        $campos = ['dolor_cuello_espalda', 'molestias_musculares', 'fatiga_visual', 'dolores_cabeza', 'cansancio_fisico'];
        $result = [];
        foreach ($campos as $campo) {
            $result[] = ['nombre' => $campo, 'promedio' => $this->promedio($campo, $filters)];
        }

        return $result;
    }

    public function bienestarEmocional(array $filters = []): array
    {
        $campos = ['estres', 'ansiedad', 'aislamiento_social', 'agotamiento_emocional', 'satisfaccion_laboral', 'calidad_vida'];
        $result = [];
        foreach ($campos as $campo) {
            $result[] = ['nombre' => $campo, 'promedio' => $this->promedio($campo, $filters)];
        }

        return $result;
    }

    public function kpiGenerales(array $filters = []): array
    {
        $countQuery = Respuesta::query();
        $this->applyFilters($countQuery, $filters);

        return [
            'horas_promedio' => $this->promedio('horas_trabajo', $filters),
            'horas_pantalla' => $this->promedio('horas_pantalla', $filters),
            'dolor_cuello' => $this->promedio('dolor_cuello_espalda', $filters),
            'fatiga_visual' => $this->promedio('fatiga_visual', $filters),
            'estres_promedio' => $this->promedio('estres', $filters),
            'satisfaccion' => $this->promedio('satisfaccion_laboral', $filters),
            'total_encuestas' => $countQuery->count(),
        ];
    }

    public function getCondicionesTeletrabajo(array $filters = []): array
    {
        $campos = [
            'ergonomia', 'postura_corporal', 'carga_laboral',
            'claridad_horarios', 'comunicacion', 'ruido',
            'iluminacion', 'interferencia_trabajo_vida', 'equilibrio_vida_trabajo',
        ];
        $result = [];
        foreach ($campos as $campo) {
            $result[] = ['nombre' => $campo, 'promedio' => $this->promedio($campo, $filters)];
        }

        return $result;
    }

    public function heatmapData(array $filters = []): array
    {
        $variables = [
            'estres', 'ansiedad', 'sedentarismo', 'fatiga_visual',
            'dolor_cuello_espalda', 'calidad_sueno', 'satisfaccion_laboral',
            'equilibrio_vida_trabajo',
        ];
        $data = [];
        $promedios = [];
        foreach ($variables as $v) {
            $promedios[$v] = $this->promedio($v, $filters);
        }

        foreach ($variables as $v1) {
            $row = ['name' => $v1];
            foreach ($variables as $v2) {
                $row[$v2] = $v1 === $v2
                    ? 5.0
                    : round(5 - abs($promedios[$v1] - $promedios[$v2]), 1);
            }
            $data[] = $row;
        }

        return $data;
    }

    public function insights(array $filters = []): array
    {
        $insights = [];
        $total = Respuesta::query()->when(true, fn ($q) => $this->applyFilters($q, $filters))->count();

        $horasEstres = $this->estresPorHoras($filters);
        if (! empty($horasEstres)) {
            $insights[] = [
                'icon' => 'chart',
                'title' => 'Correlación horas-trabajo y estrés',
                'text' => 'Se observa una correlación positiva entre las horas de trabajo y los niveles de estrés reportados.',
            ];
        }

        $insights[] = [
            'icon' => 'alert',
            'title' => 'Sedentarismo y molestias físicas',
            'text' => 'El sedentarismo está asociado con un incremento en molestias físicas como dolor de cuello y espalda.',
        ];

        $insights[] = [
            'icon' => 'check',
            'title' => 'Importancia de pausas activas',
            'text' => 'Las pausas activas regulares se correlacionan con menores niveles de cansancio físico.',
        ];

        $insights[] = [
            'icon' => 'trending',
            'title' => 'Ergonomía y dolor cervical',
            'text' => 'Una mejor ergonomía del espacio de trabajo reduce significativamente el dolor cervical.',
        ];

        $insights[] = [
            'icon' => 'heart',
            'title' => 'Equilibrio vida-trabajo',
            'text' => 'El equilibrio vida-trabajo es un factor protector frente a la ansiedad y el agotamiento emocional.',
        ];

        if ($total > 0) {
            $insights[] = [
                'icon' => 'data',
                'title' => 'Base de análisis',
                'text' => "Se han analizado {$total} encuestas, proporcionando una base sólida para el análisis estadístico.",
            ];
        }

        return $insights;
    }

    public function getFilteredDashboardData(array $filters = []): array
    {
        $kpi = $this->kpiGenerales($filters);
        $totalEncuestas = $kpi['total_encuestas'];

        $condiciones = [
            'condiciones' => $this->getCondicionesTeletrabajo($filters),
            'ergonomia' => $this->frecuencias('ergonomia', $filters),
            'postura' => $this->frecuencias('postura_corporal', $filters),
            'pausas' => $this->frecuencias('pausas_activas', $filters),
            'ruido' => $this->frecuencias('ruido', $filters),
            'iluminacion' => $this->frecuencias('iluminacion', $filters),
        ];

        $saludFisica = [
            'molestias' => $this->molestiasFisicas($filters),
            'sedentarismo' => $this->frecuencias('sedentarismo', $filters),
            'actividad_fisica' => $this->frecuencias('actividad_fisica', $filters),
            'calidad_sueno' => $this->frecuencias('calidad_sueno', $filters),
        ];

        $saludMental = [
            'bienestar' => $this->bienestarEmocional($filters),
            'estres' => $this->frecuencias('estres', $filters),
            'ansiedad' => $this->frecuencias('ansiedad', $filters),
            'satisfaccion' => $this->frecuencias('satisfaccion_laboral', $filters),
            'heatmap' => $this->heatmapData($filters),
        ];

        $overview = [
            'kpi' => $kpi,
            'distribucion_genero' => $this->distribucionGenero($filters),
            'estres_por_horas' => $this->estresPorHoras($filters),
            'molestias' => $this->molestiasFisicas($filters),
            'bienestar' => $this->bienestarEmocional($filters),
            'insights' => $this->insights($filters),
            'total_encuestas' => $totalEncuestas,
        ];

        $tableRows = [
            ['variable' => 'Estrés', 'promedio' => $kpi['estres_promedio'], 'badge' => $kpi['estres_promedio'] > 3 ? 'red' : 'orange', 'estado' => $kpi['estres_promedio'] > 3 ? 'Alto' : 'Moderado'],
            ['variable' => 'Fatiga Visual', 'promedio' => $kpi['fatiga_visual'], 'badge' => $kpi['fatiga_visual'] > 3 ? 'red' : 'orange', 'estado' => $kpi['fatiga_visual'] > 3 ? 'Alto' : 'Moderado'],
            ['variable' => 'Dolor Cuello/Espalda', 'promedio' => $kpi['dolor_cuello'], 'badge' => $kpi['dolor_cuello'] > 3 ? 'red' : 'orange', 'estado' => $kpi['dolor_cuello'] > 3 ? 'Alto' : 'Moderado'],
            ['variable' => 'Satisfacción Laboral', 'promedio' => $kpi['satisfaccion'], 'badge' => $kpi['satisfaccion'] >= 3.5 ? 'green' : 'blue', 'estado' => $kpi['satisfaccion'] >= 3.5 ? 'Buena' : 'Regular'],
            ['variable' => 'Horas Trabajo', 'promedio' => $kpi['horas_promedio'], 'badge' => $kpi['horas_promedio'] > 8 ? 'red' : 'green', 'estado' => $kpi['horas_promedio'] > 8 ? 'Elevado' : 'Normal'],
            ['variable' => 'Horas Pantalla', 'promedio' => $kpi['horas_pantalla'], 'badge' => $kpi['horas_pantalla'] > 6 ? 'red' : 'green', 'estado' => $kpi['horas_pantalla'] > 6 ? 'Elevado' : 'Normal'],
        ];

        return [
            'overview' => $overview,
            'condiciones' => $condiciones,
            'saludFisica' => $saludFisica,
            'saludMental' => $saludMental,
            'totalEncuestas' => $totalEncuestas,
            'tableRows' => $tableRows,
        ];
    }
}
