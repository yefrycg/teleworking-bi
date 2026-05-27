<?php

namespace App\Http\Controllers;

use App\Models\Respuesta;
use App\Services\DashboardService;
use App\Services\EstadisticaService;
use Dompdf\Dompdf;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService,
        protected EstadisticaService $estadisticaService
    ) {}

    public function index()
    {
        $overview = $this->dashboardService->getOverviewData();
        $condiciones = $this->dashboardService->getCondicionesData();
        $saludFisica = $this->dashboardService->getSaludFisicaData();
        $saludMental = $this->dashboardService->getSaludMentalData();
        $totalEncuestas = Respuesta::count();

        $dashboardJson = json_encode([
            'overview' => $overview,
            'condiciones' => $condiciones,
            'saludFisica' => $saludFisica,
            'saludMental' => $saludMental,
        ]);

        return view('dashboard.index', compact(
            'overview', 'condiciones', 'saludFisica', 'saludMental', 'totalEncuestas', 'dashboardJson'
        ));
    }

    public function filter(Request $request)
    {
        $filters = $request->only([
            'genero', 'edad_min', 'edad_max', 'tipo_empleo',
            'modalidad', 'tiempo_remoto', 'actividad_fisica',
        ]);

        $result = $this->dashboardService->getFilteredData($filters);

        return response()->json($result);
    }

    public function filteredData(Request $request)
    {
        $filters = $request->only([
            'genero', 'edad_min', 'edad_max', 'tipo_empleo',
            'modalidad', 'tiempo_remoto', 'actividad_fisica',
        ]);

        $data = $this->estadisticaService->getFilteredDashboardData($filters);

        return response()->json($data);
    }

    public function search(Request $request)
    {
        $q = $request->get('q', '');

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $results = [];

        $searchTerms = ['edad', 'genero', 'estres', 'ansiedad', 'fatiga', 'dolor',
            'satisfaccion', 'horas', 'pantalla', 'pausas', 'sedentarismo',
            'sueno', 'ergonomia', 'teletrabajo', 'remoto', 'hibrido',
            'carga laboral', 'comunicacion', 'ruido', 'iluminacion',
            'equilibrio', 'calidad vida', 'molestias', 'cabeza', 'cuello',
            'espalda', 'muscular', 'actividad fisica', 'bienestar',
            'emocional', 'aislamiento', 'social', 'desconexion',
        ];

        foreach ($searchTerms as $term) {
            if (stripos($term, $q) !== false) {
                $results[] = [
                    'type' => 'variable',
                    'label' => ucfirst($term),
                    'description' => "Variable relacionada con «{$term}»",
                ];
            }
        }

        if (stripos('masculino femenino no binario', $q) !== false) {
            $results[] = ['type' => 'filtro', 'label' => 'Filtro por género', 'description' => 'Filtrar encuestas por género'];
        }
        if (stripos('completo hibrido parcial remoto presencial', $q) !== false) {
            $results[] = ['type' => 'filtro', 'label' => 'Filtro por modalidad', 'description' => 'Filtrar por modalidad de teletrabajo'];
        }
        if (stripos('kpi indicador metrica', $q) !== false) {
            $results[] = ['type' => 'kpi', 'label' => 'KPIs y Métricas', 'description' => 'Ver indicadores clave del dashboard'];
        }
        if (stripos('grafico chart visualizacion', $q) !== false) {
            $results[] = ['type' => 'grafico', 'label' => 'Gráficos y Visualizaciones', 'description' => 'Explorar gráficos del dashboard'];
        }
        if (stripos('insight hallazgo conclusion', $q) !== false) {
            $results[] = ['type' => 'insight', 'label' => 'Hallazgos Principales', 'description' => 'Ver insights y conclusiones del análisis'];
        }
        if (stripos('exportar pdf reporte descargar', $q) !== false) {
            $results[] = ['type' => 'export', 'label' => 'Exportar Reporte PDF', 'description' => 'Descargar reporte completo en PDF'];
        }
        if (stripos('exportar csv datos descargar', $q) !== false) {
            $results[] = ['type' => 'export_csv', 'label' => 'Exportar Datos CSV', 'description' => 'Descargar datos en formato CSV'];
        }

        $dbResults = Respuesta::selectRaw('
                COUNT(*) as total,
                ROUND(AVG(estres + 0), 1) as estres_promedio,
                ROUND(AVG(satisfaccion_laboral + 0), 1) as satisfaccion_promedio,
                ROUND(AVG(horas_trabajo + 0), 1) as horas_promedio
            ')
            ->when(strlen($q) >= 2, fn ($query) => $query->where('genero', 'like', "%{$q}%")
                ->orWhere('tipo_empleo', 'like', "%{$q}%")
                ->orWhere('modalidad_teletrabajo', 'like', "%{$q}%")
                ->orWhere('tiempo_remoto', 'like', "%{$q}%"))
            ->first();

        if ($dbResults && $dbResults->total > 0) {
            $results[] = [
                'type' => 'db_result',
                'label' => "{$dbResults->total} encuestas encontradas",
                'description' => "Estrés: {$dbResults->estres_promedio}/5 | Satisfacción: {$dbResults->satisfaccion_promedio}/5 | Horas: {$dbResults->horas_promedio}h",
            ];
        }

        if (empty($results) && strlen($q) >= 2) {
            $results[] = [
                'type' => 'empty',
                'label' => 'Sin resultados',
                'description' => "No se encontraron resultados para «{$q}»",
            ];
        }

        return response()->json($results);
    }

    public function notifications(Request $request)
    {
        $total = Respuesta::count();

        $notifications = [
            [
                'id' => 1,
                'type' => 'info',
                'title' => 'Encuestas registradas',
                'message' => "Se han registrado {$total} encuestas en el sistema.",
                'time' => now()->subMinutes(5)->diffForHumans(),
                'read' => false,
            ],
            [
                'id' => 2,
                'type' => 'success',
                'title' => 'Datos actualizados',
                'message' => 'Los indicadores del dashboard se han actualizado correctamente.',
                'time' => now()->subMinutes(15)->diffForHumans(),
                'read' => false,
            ],
        ];

        if ($total > 0) {
            $avgEstres = round((float) Respuesta::selectRaw('AVG(estres + 0) as val')->first()->val, 1);
            $avgSatisfaccion = round((float) Respuesta::selectRaw('AVG(satisfaccion_laboral + 0) as val')->first()->val, 1);

            if ($avgEstres > 3) {
                $notifications[] = [
                    'id' => 3,
                    'type' => 'warning',
                    'title' => 'Alerta de estrés',
                    'message' => "El nivel de estrés promedio es de {$avgEstres}/5, por encima del umbral recomendado.",
                    'time' => now()->subHour()->diffForHumans(),
                    'read' => false,
                ];
            }

            if ($avgSatisfaccion < 3) {
                $notifications[] = [
                    'id' => 4,
                    'type' => 'warning',
                    'title' => 'Baja satisfacción laboral',
                    'message' => "La satisfacción laboral promedio es de {$avgSatisfaccion}/5.",
                    'time' => now()->subHour()->diffForHumans(),
                    'read' => false,
                ];
            }
        }

        if ($total < 50 && $total > 0) {
            $notifications[] = [
                'id' => 5,
                'type' => 'info',
                'title' => 'Datos insuficientes',
                'message' => 'Con menos de 50 encuestas, los análisis estadísticos pueden no ser representativos.',
                'time' => now()->subHours(2)->diffForHumans(),
                'read' => true,
            ];
        }

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => collect($notifications)->where('read', false)->count(),
        ]);
    }

    public function markNotificationsRead(Request $request)
    {
        return response()->json(['success' => true]);
    }

    public function exportCsv()
    {
        $respuestas = Respuesta::with('encuesta')->get();
        $filename = 'datos_teletrabajo_'.now()->format('Y-m-d_His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($respuestas) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");

            $columns = [
                'ID', 'Edad', 'Género', 'Tipo Empleo', 'Modalidad', 'Tiempo Remoto',
                'Horas Trabajo', 'Horas Pantalla', 'Pausas Activas',
                'Estrés', 'Ansiedad', 'Fatiga Visual', 'Dolor Cuello/Espalda',
                'Sedentarismo', 'Calidad Sueño', 'Satisfacción Laboral',
                'Equilibrio Vida-Trabajo', 'Fecha',
            ];
            fputcsv($file, $columns);

            foreach ($respuestas as $r) {
                fputcsv($file, [
                    $r->id, $r->edad, $r->genero, $r->tipo_empleo,
                    $r->modalidad_teletrabajo, $r->tiempo_remoto,
                    $r->horas_trabajo, $r->horas_pantalla, $r->pausas_activas,
                    $r->estres, $r->ansiedad, $r->fatiga_visual,
                    $r->dolor_cuello_espalda, $r->sedentarismo,
                    $r->calidad_sueno, $r->satisfaccion_laboral,
                    $r->equilibrio_vida_trabajo, $r->created_at,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        $overview = $this->dashboardService->getOverviewData();
        $condiciones = $this->dashboardService->getCondicionesData();
        $saludFisica = $this->dashboardService->getSaludFisicaData();
        $saludMental = $this->dashboardService->getSaludMentalData();

        $html = view('dashboard.export-pdf', compact(
            'overview', 'condiciones', 'saludFisica', 'saludMental'
        ))->render();

        $pdf = new Dompdf;
        $pdf->loadHtml($html);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="reporte_teletrabajo.pdf"',
        ]);
    }
}
