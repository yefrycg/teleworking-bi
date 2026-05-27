<?php

namespace App\Http\Controllers;

use App\Models\Respuesta;

class LandingController extends Controller
{
    public function index()
    {
        $totalEncuestas = Respuesta::count();
        $estresPromedio = Respuesta::avg('estres');
        $satisfaccion = Respuesta::avg('satisfaccion_laboral');
        $equilibrio = Respuesta::avg('equilibrio_vida_trabajo');
        $horasPromedio = Respuesta::avg('horas_trabajo');

        return view('landing', compact('totalEncuestas', 'estresPromedio', 'satisfaccion', 'equilibrio', 'horasPromedio'));
    }
}
