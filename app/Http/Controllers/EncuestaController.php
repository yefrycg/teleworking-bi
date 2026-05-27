<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Services\EncuestaService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EncuestaController extends Controller
{
    public function __construct(
        protected EncuestaService $encuestaService
    ) {}

    public function index()
    {
        return view('encuesta.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'edad' => 'required|integer|min:18|max:99',
            'genero' => 'required|string|max:50',
            'tipo_empleo' => 'required|string|max:100',
            'modalidad_teletrabajo' => 'required|string|max:100',
            'tiempo_remoto' => 'required|string|max:100',

            'horas_trabajo' => 'required|integer|min:1|max:24',
            'horas_pantalla' => 'required|integer|min:0|max:24',
            'pausas_activas' => 'required|integer|min:1|max:5',
            'trabajo_sin_pausas' => 'required|integer|min:1|max:5',
            'espacio_adecuado' => 'required|integer|min:1|max:5',
            'herramientas_tecnologicas' => 'required|integer|min:1|max:5',
            'fallas_tecnicas' => 'required|integer|min:1|max:5',
            'ergonomia' => 'required|integer|min:1|max:5',
            'postura_corporal' => 'required|integer|min:1|max:5',
            'carga_laboral' => 'required|integer|min:1|max:5',
            'claridad_horarios' => 'required|integer|min:1|max:5',
            'comunicacion' => 'required|integer|min:1|max:5',
            'ruido' => 'required|integer|min:1|max:5',
            'iluminacion' => 'required|integer|min:1|max:5',
            'interferencia_trabajo_vida' => 'required|integer|min:1|max:5',
            'equilibrio_vida_trabajo' => 'required|integer|min:1|max:5',

            'dolor_cuello_espalda' => 'required|integer|min:1|max:5',
            'molestias_musculares' => 'required|integer|min:1|max:5',
            'fatiga_visual' => 'required|integer|min:1|max:5',
            'dolores_cabeza' => 'required|integer|min:1|max:5',
            'cansancio_fisico' => 'required|integer|min:1|max:5',
            'sedentarismo' => 'required|integer|min:1|max:5',
            'actividad_fisica' => 'required|integer|min:1|max:5',
            'calidad_sueno' => 'required|integer|min:1|max:5',

            'estres' => 'required|integer|min:1|max:5',
            'ansiedad' => 'required|integer|min:1|max:5',
            'aislamiento_social' => 'required|integer|min:1|max:5',
            'agotamiento_emocional' => 'required|integer|min:1|max:5',
            'dificultad_desconexion' => 'required|integer|min:1|max:5',
            'satisfaccion_laboral' => 'required|integer|min:1|max:5',
            'calidad_vida' => 'required|integer|min:1|max:5',
        ]);

        $token = $request->session()->get('encuesta_token', Str::random(40));
        $request->session()->put('encuesta_token', $token);

        $encuesta = Encuesta::firstOrCreate(
            ['token' => $token],
            [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]
        );

        $validated['encuesta_id'] = $encuesta->id;
        unset($validated['edad'], $validated['genero'], $validated['tipo_empleo'],
            $validated['modalidad_teletrabajo'], $validated['tiempo_remoto']);

        $this->encuestaService->guardarRespuestas($encuesta, $validated);

        $encuesta->respuestas()->update([
            'edad' => $request->edad,
            'genero' => $request->genero,
            'tipo_empleo' => $request->tipo_empleo,
            'modalidad_teletrabajo' => $request->modalidad_teletrabajo,
            'tiempo_remoto' => $request->tiempo_remoto,
        ]);

        return response()->json(['success' => true, 'message' => 'Encuesta completada exitosamente.']);
    }

    public function gracias()
    {
        return view('encuesta.gracias');
    }
}
