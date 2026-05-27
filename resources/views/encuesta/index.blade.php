<x-guest-layout>
    <div x-data="surveyApp()" class="min-h-screen bg-[#F5F7FB]">
        {{-- Navbar --}}
        <nav class="bg-white border-b border-gray-100 sticky top-0 z-40">
            <div class="max-w-3xl mx-auto px-4 py-3 flex items-center justify-between">
                <a href="/" class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.148 2.148A12.061 12.061 0 0116.5 7.605" />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-gray-700">Encuesta de Teletrabajo</span>
                </a>
                <span class="text-xs text-gray-400" x-text="`Paso ${step} de 4`"></span>
            </div>
        </nav>

        <div class="max-w-3xl mx-auto px-4 py-8">
            {{-- Progress Bar --}}
            <div class="mb-8">
                <div class="flex items-center justify-between mb-3">
                    <template x-for="(s, i) in steps" :key="i">
                        <div class="flex items-center">
                            <div :class="{
                                'step-active': step === i + 1,
                                'step-completed': step > i + 1,
                                'step-pending': step < i + 1
                            }" class="step-number" x-text="i + 1"></div>
                            <template x-if="i < steps.length - 1">
                                <div class="w-16 sm:w-24 h-1 mx-2 rounded" :class="step > i + 1 ? 'bg-emerald-400' : 'bg-gray-200'"></div>
                            </template>
                        </div>
                    </template>
                </div>
                <div class="flex justify-between text-xs text-gray-400 px-1">
                    <span :class="step >= 1 ? 'text-primary-600 font-medium' : ''">Datos Generales</span>
                    <span :class="step >= 2 ? 'text-primary-600 font-medium' : ''">Teletrabajo</span>
                    <span :class="step >= 3 ? 'text-primary-600 font-medium' : ''">Salud Física</span>
                    <span :class="step >= 4 ? 'text-primary-600 font-medium' : ''">Salud Mental</span>
                </div>
            </div>

            <form @submit.prevent="submitForm">
                {{-- Step 1: Datos Generales --}}
                <div x-show="step === 1" x-cloak class="space-y-6">
                    <div class="card p-6 sm:p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-1">Datos Generales</h2>
                        <p class="text-sm text-gray-500 mb-6">Información demográfica básica para el análisis.</p>
                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Edad</label>
                                <input type="number" x-model="form.edad" min="18" max="99" required
                                    class="input-field" placeholder="Ej: 30">
                                <template x-if="errors.edad"><p class="mt-1 text-xs text-red-500" x-text="errors.edad"></p></template>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Género</label>
                                <select x-model="form.genero" required class="select-field">
                                    <option value="">Seleccionar</option>
                                    <option value="Masculino">Masculino</option>
                                    <option value="Femenino">Femenino</option>
                                    <option value="No binario">No binario</option>
                                    <option value="Prefiero no decirlo">Prefiero no decirlo</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tipo de Empleo</label>
                                <select x-model="form.tipo_empleo" required class="select-field">
                                    <option value="">Seleccionar</option>
                                    <option value="Tiempo completo">Tiempo completo</option>
                                    <option value="Medio tiempo">Medio tiempo</option>
                                    <option value="Freelance">Freelance</option>
                                    <option value="Contrato temporal">Contrato temporal</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Modalidad de Teletrabajo</label>
                                <select x-model="form.modalidad_teletrabajo" required class="select-field">
                                    <option value="">Seleccionar</option>
                                    <option value="Completo">Completo (100% remoto)</option>
                                    <option value="Híbrido">Híbrido</option>
                                    <option value="Parcial">Parcial</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1.5">Tiempo trabajando remotamente</label>
                                <select x-model="form.tiempo_remoto" required class="select-field">
                                    <option value="">Seleccionar</option>
                                    <option value="Menos de 6 meses">Menos de 6 meses</option>
                                    <option value="6-12 meses">6 - 12 meses</option>
                                    <option value="1-2 años">1 - 2 años</option>
                                    <option value="2-3 años">2 - 3 años</option>
                                    <option value="Más de 3 años">Más de 3 años</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Step 2: Condiciones del Teletrabajo --}}
                <div x-show="step === 2" x-cloak class="space-y-6">
                    <div class="card p-6 sm:p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-1">Condiciones del Teletrabajo</h2>
                        <p class="text-sm text-gray-500 mb-6">Evalúa las condiciones de tu entorno laboral remoto.</p>
                        <div class="space-y-6">
                            <div class="grid sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Horas de trabajo al día</label>
                                    <input type="number" x-model="form.horas_trabajo" min="1" max="24" required class="input-field" placeholder="Ej: 8">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Horas frente a pantalla</label>
                                    <input type="number" x-model="form.horas_pantalla" min="0" max="24" required class="input-field" placeholder="Ej: 6">
                                </div>
                            </div>
                            @php
                                $likertItems = [
                                    ['id' => 'pausas_activas', 'label' => '¿Realizas pausas activas regularmente?'],
                                    ['id' => 'trabajo_sin_pausas', 'label' => '¿Trabajas sin pausas por largos períodos?'],
                                    ['id' => 'espacio_adecuado', 'label' => '¿Tu espacio de trabajo es adecuado?'],
                                    ['id' => 'herramientas_tecnologicas', 'label' => '¿Tienes herramientas tecnológicas adecuadas?'],
                                    ['id' => 'fallas_tecnicas', 'label' => '¿Sufres fallas técnicas frecuentemente?'],
                                    ['id' => 'ergonomia', 'label' => '¿Tu espacio de trabajo es ergonómico?'],
                                    ['id' => 'postura_corporal', 'label' => '¿Mantienes una postura corporal adecuada?'],
                                    ['id' => 'carga_laboral', 'label' => '¿Tu carga laboral es manejable?'],
                                    ['id' => 'claridad_horarios', 'label' => '¿Tienes claridad en tus horarios?'],
                                    ['id' => 'comunicacion', 'label' => '¿La comunicación con tu equipo es efectiva?'],
                                    ['id' => 'ruido', 'label' => '¿El ruido ambiental afecta tu concentración?'],
                                    ['id' => 'iluminacion', 'label' => '¿La iluminación de tu espacio es adecuada?'],
                                    ['id' => 'interferencia_trabajo_vida', 'label' => '¿El trabajo interfiere con tu vida personal?'],
                                    ['id' => 'equilibrio_vida_trabajo', 'label' => '¿Tienes equilibrio entre vida y trabajo?'],
                                ];
                            @endphp
                            @foreach ($likertItems as $item)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $item['label'] }}</label>
                                    <div class="flex gap-1 sm:gap-3">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <label class="likert-option flex-1 min-w-0"
                                                :class="form.{{ $item['id'] }} == {{ $i }} ? 'selected' : ''">
                                                <input type="radio" x-model="form.{{ $item['id'] }}" value="{{ $i }}" class="sr-only">
                                                <span class="text-xs font-medium" :class="form.{{ $item['id'] }} == {{ $i }} ? 'text-primary-700' : 'text-gray-400'">{{ $i }}</span>
                                                <span class="hidden sm:block text-[10px] text-gray-400 text-center leading-tight">
                                                    @switch($i)
                                                        @case(1) Muy bajo @break
                                                        @case(2) Bajo @break
                                                        @case(3) Medio @break
                                                        @case(4) Alto @break
                                                        @case(5) Muy alto @break
                                                    @endswitch
                                                </span>
                                            </label>
                                        @endfor
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Step 3: Salud Física --}}
                <div x-show="step === 3" x-cloak class="space-y-6">
                    <div class="card p-6 sm:p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-1">Salud Física</h2>
                        <p class="text-sm text-gray-500 mb-6">Síntomas y condiciones físicas relacionadas con el teletrabajo.</p>
                        <div class="space-y-6">
                            @php
                                $fisicaItems = [
                                    ['id' => 'dolor_cuello_espalda', 'label' => '¿Sientes dolor de cuello o espalda?'],
                                    ['id' => 'molestias_musculares', 'label' => '¿Tienes molestias musculares?'],
                                    ['id' => 'fatiga_visual', 'label' => '¿Sufres de fatiga visual?'],
                                    ['id' => 'dolores_cabeza', 'label' => '¿Tienes dolores de cabeza frecuentes?'],
                                    ['id' => 'cansancio_fisico', 'label' => '¿Sientes cansancio físico?'],
                                    ['id' => 'sedentarismo', 'label' => '¿Consideras que tienes un estilo de vida sedentario?'],
                                    ['id' => 'actividad_fisica', 'label' => '¿Realizas actividad física regularmente?'],
                                    ['id' => 'calidad_sueno', 'label' => '¿Cómo calificas la calidad de tu sueño?'],
                                ];
                            @endphp
                            @foreach ($fisicaItems as $item)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $item['label'] }}</label>
                                    <div class="flex gap-1 sm:gap-3">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <label class="likert-option flex-1 min-w-0"
                                                :class="form.{{ $item['id'] }} == {{ $i }} ? 'selected' : ''">
                                                <input type="radio" x-model="form.{{ $item['id'] }}" value="{{ $i }}" class="sr-only">
                                                <span class="text-xs font-medium" :class="form.{{ $item['id'] }} == {{ $i }} ? 'text-primary-700' : 'text-gray-400'">{{ $i }}</span>
                                                <span class="hidden sm:block text-[10px] text-gray-400 text-center leading-tight">
                                                    @switch($i)
                                                        @case(1) Nunca @break
                                                        @case(2) Casi nunca @break
                                                        @case(3) A veces @break
                                                        @case(4) Casi siempre @break
                                                        @case(5) Siempre @break
                                                    @endswitch
                                                </span>
                                            </label>
                                        @endfor
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Step 4: Salud Mental --}}
                <div x-show="step === 4" x-cloak class="space-y-6">
                    <div class="card p-6 sm:p-8">
                        <h2 class="text-xl font-bold text-gray-900 mb-1">Salud Mental</h2>
                        <p class="text-sm text-gray-500 mb-6">Bienestar emocional y salud mental en el contexto del teletrabajo.</p>
                        <div class="space-y-6">
                            @php
                                $mentalItems = [
                                    ['id' => 'estres', 'label' => '¿Con qué frecuencia sientes estrés laboral?'],
                                    ['id' => 'ansiedad', 'label' => '¿Experimentas ansiedad relacionada con el trabajo?'],
                                    ['id' => 'aislamiento_social', 'label' => '¿Sientes aislamiento social?'],
                                    ['id' => 'agotamiento_emocional', 'label' => '¿Sientes agotamiento emocional?'],
                                    ['id' => 'dificultad_desconexion', 'label' => '¿Te cuesta desconectarte del trabajo?'],
                                    ['id' => 'satisfaccion_laboral', 'label' => '¿Estás satisfecho con tu trabajo?'],
                                    ['id' => 'calidad_vida', 'label' => '¿Cómo calificas tu calidad de vida actual?'],
                                ];
                            @endphp
                            @foreach ($mentalItems as $item)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $item['label'] }}</label>
                                    <div class="flex gap-1 sm:gap-3">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <label class="likert-option flex-1 min-w-0"
                                                :class="form.{{ $item['id'] }} == {{ $i }} ? 'selected' : ''">
                                                <input type="radio" x-model="form.{{ $item['id'] }}" value="{{ $i }}" class="sr-only">
                                                <span class="text-xs font-medium" :class="form.{{ $item['id'] }} == {{ $i }} ? 'text-primary-700' : 'text-gray-400'">{{ $i }}</span>
                                                <span class="hidden sm:block text-[10px] text-gray-400 text-center leading-tight">
                                                    @switch($i)
                                                        @case(1) Nunca @break
                                                        @case(2) Casi nunca @break
                                                        @case(3) A veces @break
                                                        @case(4) Casi siempre @break
                                                        @case(5) Siempre @break
                                                    @endswitch
                                                </span>
                                            </label>
                                        @endfor
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="card p-6 sm:p-8 bg-gradient-to-br from-primary-50 to-blue-50 border-primary-100">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-primary-100 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-gray-900">Tus respuestas son anónimas</h3>
                                <p class="text-sm text-gray-500 mt-1">Todos los datos se almacenan de forma segura y anónima. No se recopila información personal identificable.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Navigation --}}
                <div class="flex items-center justify-between mt-6">
                    <button type="button" @click="prevStep" x-show="step > 1"
                        class="btn-secondary px-6 py-2.5">
                        <svg class="w-4 h-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        Anterior
                    </button>
                    <div x-show="step < 4" class="ml-auto">
                        <button type="button" @click="nextStep" class="btn-primary px-6 py-2.5">
                            Siguiente
                            <svg class="w-4 h-4 ml-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                    <div x-show="step === 4" class="ml-auto">
                        <button type="submit" :disabled="loading"
                            class="btn-primary px-8 py-2.5" :class="loading ? 'opacity-70 cursor-not-allowed' : ''">
                            <svg x-show="loading" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span x-text="loading ? 'Enviando...' : 'Enviar Encuesta'"></span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Toast --}}
        <div x-show="toast.show" x-cloak x-transition.duration.300ms
            class="fixed bottom-6 right-6 z-50 card p-4 shadow-lg border-l-4"
            :class="toast.type === 'success' ? 'border-l-emerald-500' : 'border-l-red-500'">
            <div class="flex items-center gap-3">
                <svg x-show="toast.type === 'success'" class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <svg x-show="toast.type === 'error'" class="w-5 h-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-sm font-medium text-gray-900" x-text="toast.message"></p>
            </div>
        </div>
    </div>

    <script>
        function surveyApp() {
            return {
                step: 1,
                loading: false,
                toast: { show: false, message: '', type: 'success' },
                steps: [1, 2, 3, 4],
                errors: {},
                form: {
                    edad: '', genero: '', tipo_empleo: '', modalidad_teletrabajo: '', tiempo_remoto: '',
                    horas_trabajo: '', horas_pantalla: '',
                    pausas_activas: '', trabajo_sin_pausas: '', espacio_adecuado: '', herramientas_tecnologicas: '',
                    fallas_tecnicas: '', ergonomia: '', postura_corporal: '', carga_laboral: '', claridad_horarios: '',
                    comunicacion: '', ruido: '', iluminacion: '', interferencia_trabajo_vida: '', equilibrio_vida_trabajo: '',
                    dolor_cuello_espalda: '', molestias_musculares: '', fatiga_visual: '', dolores_cabeza: '',
                    cansancio_fisico: '', sedentarismo: '', actividad_fisica: '', calidad_sueno: '',
                    estres: '', ansiedad: '', aislamiento_social: '', agotamiento_emocional: '',
                    dificultad_desconexion: '', satisfaccion_laboral: '', calidad_vida: '',
                },
                nextStep() {
                    if (this.validateStep()) {
                        this.step++;
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                },
                prevStep() {
                    this.step--;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },
                validateStep() {
                    this.errors = {};
                    if (this.step === 1) {
                        if (!this.form.edad || this.form.edad < 18 || this.form.edad > 99) this.errors.edad = 'Edad debe ser entre 18 y 99';
                        if (!this.form.genero) this.errors.genero = 'Selecciona una opción';
                        if (!this.form.tipo_empleo) this.errors.tipo_empleo = 'Selecciona una opción';
                        if (!this.form.modalidad_teletrabajo) this.errors.modalidad_teletrabajo = 'Selecciona una opción';
                        if (!this.form.tiempo_remoto) this.errors.tiempo_remoto = 'Selecciona una opción';
                    }
                    return Object.keys(this.errors).length === 0;
                },
                submitForm() {
                    this.loading = true;
                    this.errors = {};

                    const formData = new FormData();
                    Object.entries(this.form).forEach(([key, value]) => {
                        formData.append(key, value);
                    });

                    fetch('{{ route('encuesta.store') }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        body: formData
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            window.location.href = '{{ route('encuesta.gracias') }}';
                        } else {
                            this.toast = { show: true, message: data.message || 'Error al enviar', type: 'error' };
                            setTimeout(() => this.toast.show = false, 4000);
                        }
                    })
                    .catch(e => {
                        this.toast = { show: true, message: 'Error de conexión', type: 'error' };
                        setTimeout(() => this.toast.show = false, 4000);
                    })
                    .finally(() => this.loading = false);
                }
            }
        }
    </script>
</x-guest-layout>
