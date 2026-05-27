<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reporte de Teletrabajo - Teleworking BI</title>
    <style>
        @page { margin: 20mm 15mm; }
        body { font-family: 'DejaVu Sans', sans-serif; color: #1f2937; font-size: 10pt; line-height: 1.5; }
        .header { text-align: center; padding-bottom: 15px; border-bottom: 2px solid #3b82f6; margin-bottom: 20px; }
        .header h1 { font-size: 18pt; color: #1e3a8a; margin: 0 0 4px; }
        .header p { font-size: 8pt; color: #6b7280; margin: 0; }
        .section { margin-bottom: 20px; }
        .section h2 { font-size: 12pt; color: #2563eb; border-bottom: 1px solid #e5e7eb; padding-bottom: 5px; margin: 0 0 10px; }
        .kpi-grid { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 15px; }
        .kpi-card { flex: 1; min-width: 120px; border: 1px solid #e5e7eb; border-radius: 6px; padding: 8px 10px; text-align: center; }
        .kpi-card .value { font-size: 16pt; font-weight: bold; color: #111827; }
        .kpi-card .label { font-size: 7pt; color: #6b7280; margin-top: 2px; }
        .kpi-card .suffix { font-size: 9pt; color: #9ca3af; font-weight: normal; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th { background: #eff6ff; color: #1e40af; font-size: 8pt; text-transform: uppercase; letter-spacing: 0.5px; padding: 6px 8px; text-align: left; border-bottom: 2px solid #bfdbfe; }
        td { padding: 5px 8px; border-bottom: 1px solid #f3f4f6; font-size: 9pt; }
        tr:nth-child(even) td { background: #fafafa; }
        .badge { display: inline-block; padding: 1px 6px; border-radius: 10px; font-size: 7pt; font-weight: bold; }
        .badge-red { background: #fef2f2; color: #dc2626; }
        .badge-orange { background: #fff7ed; color: #ea580c; }
        .badge-green { background: #f0fdf4; color: #16a34a; }
        .badge-blue { background: #eff6ff; color: #2563eb; }
        .progress-bar { height: 6px; background: #f3f4f6; border-radius: 3px; overflow: hidden; width: 80px; }
        .progress-fill { height: 100%; background: #3b82f6; border-radius: 3px; }
        .footer { text-align: center; font-size: 7pt; color: #9ca3af; border-top: 1px solid #e5e7eb; padding-top: 10px; margin-top: 20px; }
        .insight-item { border-left: 3px solid #3b82f6; padding: 6px 10px; margin-bottom: 6px; background: #f9fafb; border-radius: 0 4px 4px 0; }
        .insight-item h4 { margin: 0 0 2px; font-size: 9pt; color: #111827; }
        .insight-item p { margin: 0; font-size: 8pt; color: #6b7280; }
        .filters-info { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 8px 12px; margin-bottom: 15px; font-size: 8pt; color: #6b7280; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Teleworking <span style="color:#3b82f6;">BI</span></h1>
        <p>Reporte Analítico de Teletrabajo y Salud</p>
        <p>Generado: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="section">
        <h2>Indicadores Clave (KPIs)</h2>
        <div class="kpi-grid">
            @php
                $kpiItems = [
                    ['label' => 'Horas Trabajo', 'value' => $overview['kpi']['horas_promedio'], 'suffix' => ' hrs'],
                    ['label' => 'Horas Pantalla', 'value' => $overview['kpi']['horas_pantalla'], 'suffix' => ' hrs'],
                    ['label' => 'Dolor Cuello/Espalda', 'value' => $overview['kpi']['dolor_cuello'], 'suffix' => '/5'],
                    ['label' => 'Fatiga Visual', 'value' => $overview['kpi']['fatiga_visual'], 'suffix' => '/5'],
                    ['label' => 'Estrés Promedio', 'value' => $overview['kpi']['estres_promedio'], 'suffix' => '/5'],
                    ['label' => 'Satisfacción', 'value' => $overview['kpi']['satisfaccion'], 'suffix' => '/5'],
                ];
            @endphp
            @foreach ($kpiItems as $kpi)
                <div class="kpi-card">
                    <div class="value">{{ number_format($kpi['value'], 1) }} <span class="suffix">{{ $kpi['suffix'] }}</span></div>
                    <div class="label">{{ $kpi['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="section">
        <h2>Resumen de Variables</h2>
        <table>
            <thead>
                <tr>
                    <th>Variable</th>
                    <th>Promedio</th>
                    <th>Estado</th>
                    <th>Progreso</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $rows = [
                        ['variable' => 'Estrés', 'promedio' => $overview['kpi']['estres_promedio'], 'badge' => $overview['kpi']['estres_promedio'] > 3 ? 'red' : 'orange', 'estado' => $overview['kpi']['estres_promedio'] > 3 ? 'Alto' : 'Moderado'],
                        ['variable' => 'Fatiga Visual', 'promedio' => $overview['kpi']['fatiga_visual'], 'badge' => $overview['kpi']['fatiga_visual'] > 3 ? 'red' : 'orange', 'estado' => $overview['kpi']['fatiga_visual'] > 3 ? 'Alto' : 'Moderado'],
                        ['variable' => 'Dolor Cuello/Espalda', 'promedio' => $overview['kpi']['dolor_cuello'], 'badge' => $overview['kpi']['dolor_cuello'] > 3 ? 'red' : 'orange', 'estado' => $overview['kpi']['dolor_cuello'] > 3 ? 'Alto' : 'Moderado'],
                        ['variable' => 'Satisfacción Laboral', 'promedio' => $overview['kpi']['satisfaccion'], 'badge' => $overview['kpi']['satisfaccion'] >= 3.5 ? 'green' : 'blue', 'estado' => $overview['kpi']['satisfaccion'] >= 3.5 ? 'Buena' : 'Regular'],
                        ['variable' => 'Horas Trabajo', 'promedio' => $overview['kpi']['horas_promedio'], 'badge' => $overview['kpi']['horas_promedio'] > 8 ? 'red' : 'green', 'estado' => $overview['kpi']['horas_promedio'] > 8 ? 'Elevado' : 'Normal'],
                        ['variable' => 'Horas Pantalla', 'promedio' => $overview['kpi']['horas_pantalla'], 'badge' => $overview['kpi']['horas_pantalla'] > 6 ? 'red' : 'green', 'estado' => $overview['kpi']['horas_pantalla'] > 6 ? 'Elevado' : 'Normal'],
                    ];
                @endphp
                @foreach ($rows as $row)
                    <tr>
                        <td><strong>{{ $row['variable'] }}</strong></td>
                        <td>{{ number_format($row['promedio'], 1) }} / 5.0</td>
                        <td><span class="badge badge-{{ $row['badge'] }}">{{ $row['estado'] }}</span></td>
                        <td><div class="progress-bar"><div class="progress-fill" style="width: {{ ($row['promedio'] / 5) * 100 }}%"></div></div></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Hallazgos Principales</h2>
        @foreach ($overview['insights'] as $insight)
            <div class="insight-item">
                <h4>{{ $insight['title'] }}</h4>
                <p>{{ $insight['text'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="page-break"></div>

    <div class="section">
        <h2>Detalle de Variables Analizadas</h2>
        <table>
            <thead>
                <tr>
                    <th>Categoría</th>
                    <th>Variable</th>
                    <th>Promedio</th>
                    <th>Interpretación</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $details = [
                        ['Condiciones', 'Ergonomía', $overview['kpi']['dolor_cuello'] ?? 0, 'Menor puntaje indica mejor ergonomía'],
                        ['Condiciones', 'Pausas Activas', $overview['kpi']['estres_promedio'] ?? 0, 'Frecuencia de pausas durante la jornada'],
                        ['Condiciones', 'Equilibrio Vida-Trabajo', $overview['kpi']['satisfaccion'] ?? 0, 'Capacidad de separar vida laboral y personal'],
                        ['Salud Física', 'Sedentarismo', $overview['kpi']['fatiga_visual'] ?? 0, 'Nivel de actividad sedentaria reportado'],
                        ['Salud Física', 'Calidad del Sueño', $overview['kpi']['horas_promedio'] ?? 0, 'Calidad del descanso nocturno'],
                        ['Salud Mental', 'Estrés', $overview['kpi']['estres_promedio'] ?? 0, 'Nivel de estrés laboral percibido'],
                        ['Salud Mental', 'Satisfacción Laboral', $overview['kpi']['satisfaccion'] ?? 0, 'Grado de satisfacción con el trabajo'],
                    ];
                @endphp
                @foreach ($details as $row)
                    <tr>
                        <td>{{ $row[0] }}</td>
                        <td>{{ $row[1] }}</td>
                        <td>{{ number_format($row[2], 1) }} / 5.0</td>
                        <td style="font-size:8pt;color:#6b7280;">{{ $row[3] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Distribución de Encuestas</h2>
        <table>
            <thead>
                <tr>
                    <th>Métrica</th>
                    <th>Valor</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Total Encuestas</td><td><strong>{{ $overview['total_encuestas'] }}</strong></td></tr>
                <tr><td>Horas Promedio</td><td>{{ number_format($overview['kpi']['horas_promedio'], 1) }} hrs</td></tr>
                <tr><td>Estrés Promedio</td><td>{{ number_format($overview['kpi']['estres_promedio'], 1) }} / 5</td></tr>
                <tr><td>Satisfacción Promedio</td><td>{{ number_format($overview['kpi']['satisfaccion'], 1) }} / 5</td></tr>
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Teleworking BI &mdash; Sistema de Análisis de Teletrabajo y Salud</p>
        <p>Este reporte fue generado automáticamente el {{ now()->format('d/m/Y \a \l\a\s H:i') }}</p>
    </div>
</body>
</html>
