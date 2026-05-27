<x-guest-layout>
    <div x-data="{ mobileMenu: false }" class="min-h-screen">
        {{-- Navbar --}}
        <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-xl border-b border-gray-100/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <a href="/" class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center shadow-xs">
                            <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.148 2.148A12.061 12.061 0 0116.5 7.605" />
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-gray-900">Teleworking <span class="text-primary-600">BI</span></span>
                    </a>

                    <div class="hidden md:flex items-center gap-8">
                        <a href="#project" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors">Proyecto</a>
                        <a href="#variables" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors">Variables</a>
                        <a href="#dashboard" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors">Dashboard</a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-primary text-sm">Ir al Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-secondary text-sm">Iniciar Sesión</a>
                            <a href="{{ route('encuesta.index') }}" class="btn-primary text-sm">Responder Encuesta</a>
                        @endauth
                    </div>

                    <button @click="mobileMenu = !mobileMenu" class="md:hidden btn-ghost">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div x-show="mobileMenu" x-cloak class="md:hidden border-t border-gray-100 bg-white px-4 py-4 space-y-3">
                <a href="#project" @click="mobileMenu = false" class="block text-sm font-medium text-gray-600 hover:text-gray-900">Proyecto</a>
                <a href="#variables" @click="mobileMenu = false" class="block text-sm font-medium text-gray-600 hover:text-gray-900">Variables</a>
                <a href="#dashboard" @click="mobileMenu = false" class="block text-sm font-medium text-gray-600 hover:text-gray-900">Dashboard</a>
                @auth
                    <a href="{{ route('dashboard') }}" @click="mobileMenu = false" class="btn-primary text-sm text-center block">Ir al Dashboard</a>
                @else
                    <a href="{{ route('login') }}" @click="mobileMenu = false" class="btn-secondary text-sm text-center block">Iniciar Sesión</a>
                    <a href="{{ route('encuesta.index') }}" @click="mobileMenu = false" class="btn-primary text-sm text-center block">Responder Encuesta</a>
                @endauth
            </div>
        </nav>

        {{-- Hero --}}
        <section class="relative pt-32 pb-20 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-primary-50/60 via-white to-purple-50/40"></div>
            <div class="absolute -top-40 -right-40 w-96 h-96 rounded-full bg-primary-100/40 blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-96 h-96 rounded-full bg-purple-100/40 blur-3xl"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-primary-50 text-primary-700 text-sm font-medium mb-6">
                            <span class="w-1.5 h-1.5 rounded-full bg-primary-500 animate-pulse"></span>
                            Proyecto de Investigación
                        </div>
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-gray-900 leading-[1.1] tracking-tight">
                            Análisis del
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-600 to-purple-600">Teletrabajo</span>
                            y su Impacto en la Salud
                        </h1>
                        <p class="mt-6 text-lg text-gray-500 leading-relaxed max-w-xl">
                            Plataforma inteligente de análisis de datos que correlaciona las condiciones del teletrabajo con indicadores de salud física y mental. Generamos insights accionables para mejorar el bienestar laboral.
                        </p>
                        <div class="mt-8 flex flex-wrap gap-4">
                            <a href="{{ route('encuesta.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 shadow-lg shadow-primary-500/20 active:scale-[0.98] transition-all duration-150">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Responder Encuesta
                            </a>
                            @guest
                                <a href="{{ route('login') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white text-gray-700 font-semibold rounded-xl border border-gray-200 hover:bg-gray-50 hover:border-gray-300 transition-all duration-150">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                    </svg>
                                    Iniciar Sesión
                                </a>
                            @endguest
                        </div>
                        <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-gray-400">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Datos anónimos
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Análisis en tiempo real
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Resultados accionables
                            </span>
                        </div>
                    </div>
                    <div class="relative">
                        <div class="bg-white rounded-2xl p-1 shadow-xl shadow-gray-200/40">
                            <div class="bg-gradient-to-br from-gray-900 to-gray-800 rounded-xl p-6 text-white overflow-hidden relative">
                                <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-bl from-primary-500/20 to-transparent rounded-bl-full"></div>
                                <div class="flex items-center justify-between mb-6">
                                    <div class="flex items-center gap-3">
                                        <div class="flex -space-x-2">
                                            <div class="w-8 h-8 rounded-full bg-primary-500 border-2 border-gray-800"></div>
                                            <div class="w-8 h-8 rounded-full bg-purple-500 border-2 border-gray-800"></div>
                                        </div>
                                        <span class="text-sm text-gray-400">+{{ number_format($totalEncuestas) }} respuestas</span>
                                    </div>
                                    <span class="text-xs text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded-full font-medium">En vivo</span>
                                </div>
                                <div class="space-y-5">
                                    <div>
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="text-sm text-gray-400">Estrés promedio</span>
                                            <span class="text-lg font-bold text-amber-400">{{ number_format($estresPromedio, 1) }}</span>
                                        </div>
                                        <div class="h-2 bg-gray-700 rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-amber-500 to-red-500 rounded-full transition-all" style="width: 64%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="text-sm text-gray-400">Satisfacción laboral</span>
                                            <span class="text-lg font-bold text-emerald-400">{{ number_format($satisfaccion, 1) }}</span>
                                        </div>
                                        <div class="h-2 bg-gray-700 rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-emerald-500 to-green-500 rounded-full transition-all" style="width: 76%"></div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="flex items-center justify-between mb-1.5">
                                            <span class="text-sm text-gray-400">Equilibrio vida-trabajo</span>
                                            <span class="text-lg font-bold text-blue-400">{{ number_format($equilibrio, 1) }}</span>
                                        </div>
                                        <div class="h-2 bg-gray-700 rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-blue-500 to-cyan-500 rounded-full transition-all" style="width: 70%"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-6 pt-4 border-t border-gray-700/50 flex items-center justify-between text-sm">
                                    <span class="text-gray-400">Horas promedio de trabajo</span>
                                    <span class="font-semibold text-white">{{ number_format($horasPromedio, 1) }} hrs</span>
                                </div>
                            </div>
                        </div>
                        <div class="absolute -bottom-4 -right-4 w-24 h-24 bg-gradient-to-br from-primary-400 to-purple-500 rounded-2xl -z-10 blur-sm opacity-50"></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Stats --}}
        <section class="py-16 bg-white border-y border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    @php $stats = [
                        ['value' => number_format($totalEncuestas), 'label' => 'Encuestas realizadas'],
                        ['value' => '8', 'label' => 'Variables analizadas'],
                        ['value' => '4', 'label' => 'Dimensiones de estudio'],
                        ['value' => '100%', 'label' => 'Anónimo y seguro'],
                    ]; @endphp
                    @foreach ($stats as $s)
                        <div class="text-center">
                            <div class="text-3xl font-bold text-gray-900">{{ $s['value'] }}</div>
                            <div class="text-sm text-gray-500 mt-1">{{ $s['label'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Project --}}
        <section id="project" class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">Sobre el Proyecto</h2>
                    <p class="mt-4 text-lg text-gray-500">Investigación orientada al análisis de las condiciones del teletrabajo y su relación con la salud física y mental de los trabajadores.</p>
                </div>
                <div class="grid md:grid-cols-3 gap-8">
                    @php $features = [
                        ['name' => 'Recolección de Datos', 'desc' => 'Encuesta digital estructurada que captura información multidimensional sobre condiciones laborales y salud.', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'from' => 'from-blue-50', 'to' => 'to-blue-100', 'iconBg' => 'text-primary-600'],
                        ['name' => 'Análisis Estadístico', 'desc' => 'Procesamiento y correlación de variables para identificar patrones y tendencias significativas.', 'icon' => 'M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z', 'from' => 'from-purple-50', 'to' => 'to-purple-100', 'iconBg' => 'text-purple-600'],
                        ['name' => 'Dashboard Interactivo', 'desc' => 'Visualizaciones dinámicas que permiten explorar los hallazgos de forma intuitiva y profesional.', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'from' => 'from-emerald-50', 'to' => 'to-emerald-100', 'iconBg' => 'text-emerald-600'],
                    ]; @endphp
                    @foreach ($features as $f)
                        <div class="bg-white rounded-2xl p-6 hover:shadow-md transition-all duration-200">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br {{ $f['from'] }} {{ $f['to'] }} flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 {{ $f['iconBg'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $f['icon'] }}"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $f['name'] }}</h3>
                            <p class="mt-2 text-sm text-gray-500">{{ $f['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Variables --}}
        <section id="variables" class="py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">Variables Analizadas</h2>
                    <p class="mt-4 text-lg text-gray-500">Dimensiones clave para comprender el impacto del teletrabajo en la salud integral.</p>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @php
                        $vars = [
                            ['name' => 'Estrés', 'icon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'bg' => 'bg-red-50', 'text' => 'text-red-600', 'desc' => 'Niveles de estrés laboral percibido en el entorno de teletrabajo.'],
                            ['name' => 'Ergonomía', 'icon' => 'M3 15l4-4m0 0l4 4m-4-4v12', 'bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'desc' => 'Evaluación de las condiciones ergonómicas del espacio de trabajo remoto.'],
                            ['name' => 'Sedentarismo', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'bg' => 'bg-orange-50', 'text' => 'text-orange-600', 'desc' => 'Nivel de actividad física y tiempo en posición sedentaria durante la jornada.'],
                            ['name' => 'Ansiedad', 'icon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'bg' => 'bg-purple-50', 'text' => 'text-purple-600', 'desc' => 'Síntomas de ansiedad relacionados con el trabajo remoto y aislamiento.'],
                            ['name' => 'Equilibrio Vida-Trabajo', 'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'desc' => 'Capacidad de desconexión y balance entre responsabilidades laborales y personales.'],
                            ['name' => 'Salud Física', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'desc' => 'Molestias musculoesqueléticas, fatiga visual y otros síntomas físicos.'],
                        ];
                    @endphp
                    @foreach ($vars as $v)
                        <div class="bg-white rounded-2xl p-6 hover:shadow-md transition-all duration-200 group">
                            <div class="flex items-center gap-4 mb-3">
                                <div class="w-10 h-10 rounded-xl {{ $v['bg'] }} flex items-center justify-center group-hover:scale-110 transition-transform">
                                    <svg class="w-5 h-5 {{ $v['text'] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $v['icon'] }}"/>
                                    </svg>
                                </div>
                                <h3 class="font-semibold text-gray-900">{{ $v['name'] }}</h3>
                            </div>
                            <p class="text-sm text-gray-500">{{ $v['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Dashboard Preview --}}
        <section id="dashboard" class="py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto mb-16">
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 tracking-tight">Dashboard Analytics</h2>
                    <p class="mt-4 text-lg text-gray-500">Visualización interactiva de datos con métricas en tiempo real, gráficos dinámicos y filtros inteligentes.</p>
                </div>
                <div class="bg-white rounded-2xl overflow-hidden shadow-xl shadow-gray-200/30">
                    <div class="bg-gray-50 px-6 py-3 flex items-center gap-2 border-b border-gray-100">
                        <div class="w-3 h-3 rounded-full bg-red-400"></div>
                        <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                        <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                        <span class="ml-3 text-sm text-gray-400">dashboard.teleworking.bi</span>
                    </div>
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                                <div class="h-3 w-20 skeleton"></div>
                                <div class="h-6 w-16 skeleton"></div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4 space-y-2">
                                <div class="h-3 w-20 skeleton"></div>
                                <div class="h-6 w-16 skeleton"></div>
                            </div>
                            <div class="bg-gray-50 rounded-xl p-4 space-y-2 hidden sm:block">
                                <div class="h-3 w-20 skeleton"></div>
                                <div class="h-6 w-16 skeleton"></div>
                            </div>
                        </div>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="h-40 skeleton"></div>
                            <div class="h-40 skeleton"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- CTA --}}
        <section class="py-20 bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 relative overflow-hidden">
            <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'white\'%3E%3Cpath d=\'M36 34v2H24v-2h12zM36 24v2H24v-2h12z\'/%3E%3C/g%3E%3C/svg%3E')"></div>
            <div class="absolute top-0 -left-40 w-96 h-96 rounded-full bg-white/5 blur-3xl"></div>
            <div class="absolute bottom-0 -right-40 w-96 h-96 rounded-full bg-white/5 blur-3xl"></div>
            <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl sm:text-4xl font-bold text-white tracking-tight">¿Teletrabajas? Tu opinión importa</h2>
                <p class="mt-4 text-lg text-primary-100 max-w-2xl mx-auto">Contribuye a esta investigación respondiendo nuestra encuesta anónima. Los datos recopilados ayudarán a entender mejor el impacto del teletrabajo en la salud.</p>
                <div class="mt-10 flex flex-wrap justify-center gap-4">
                    <a href="{{ route('encuesta.index') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-primary-700 font-semibold rounded-xl hover:bg-primary-50 shadow-xl shadow-black/10 transition-all duration-150 active:scale-[0.98]">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Responder Encuesta
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-white/10 text-white font-semibold rounded-xl border border-white/20 hover:bg-white/20 transition-all duration-150">
                            Acceso Investigadores
                        </a>
                    @endguest
                </div>
            </div>
        </section>

        {{-- Footer --}}
        <footer class="bg-gray-900 text-gray-400 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-4 gap-8">
                    <div class="md:col-span-2">
                        <div class="flex items-center gap-2.5 mb-4">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.148 2.148A12.061 12.061 0 0116.5 7.605" />
                                </svg>
                            </div>
                            <span class="text-lg font-bold text-white">Teleworking <span class="text-primary-400">BI</span></span>
                        </div>
                        <p class="text-sm max-w-md leading-relaxed">Plataforma de análisis e investigación sobre las condiciones del teletrabajo y su impacto en la salud física y mental de los trabajadores.</p>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-white mb-4">Enlaces</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#project" class="hover:text-white transition-colors">Proyecto</a></li>
                            <li><a href="#variables" class="hover:text-white transition-colors">Variables</a></li>
                            <li><a href="#dashboard" class="hover:text-white transition-colors">Dashboard</a></li>
                            <li><a href="{{ route('encuesta.index') }}" class="hover:text-white transition-colors">Encuesta</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-white mb-4">Legal</h4>
                        <ul class="space-y-2 text-sm">
                            <li><a href="#" class="hover:text-white transition-colors">Privacidad</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Términos</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Cookies</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-10 pt-8 border-t border-gray-800 text-sm text-center">© {{ date('Y') }} Teleworking BI. Todos los derechos reservados. Proyecto de investigación académica.</div>
            </div>
        </footer>
    </div>
</x-guest-layout>
