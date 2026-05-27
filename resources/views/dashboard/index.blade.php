<x-app-layout>
    <div x-data="dashboardApp()" class="flex h-screen overflow-hidden bg-surface">
        {{-- Sidebar Desktop --}}
        <aside class="hidden lg:flex lg:flex-col w-72 bg-white border-r border-gray-100 h-screen sticky top-0 shrink-0">
            <div class="p-5 border-b border-gray-100">
                <a href="/" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center shadow-xs">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.148 2.148A12.061 12.061 0 0116.5 7.605" />
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-gray-900">Teleworking <span class="text-primary-600">BI</span></span>
                </a>
            </div>

            <div class="flex-1 overflow-y-auto scrollbar-thin p-4 space-y-1">
                <div class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-3 px-3">Filtros</div>
                <div class="space-y-5">
                    <div class="filter-group">
                        <span class="filter-label">Género</span>
                        <div class="space-y-1">
                            @foreach (['' => 'Todos', 'Masculino' => 'Masculino', 'Femenino' => 'Femenino', 'No binario' => 'No binario'] as $val => $label)
                                <label class="flex items-center gap-2 px-3 py-1.5 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors text-sm">
                                    <input type="radio" x-model="filters.genero" value="{{ $val }}" class="rounded-full border-gray-300 text-primary-600 focus:ring-primary-500/30">
                                    <span class="text-gray-600">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="filter-group">
                        <span class="filter-label">Edad</span>
                        <div class="flex gap-2">
                            <input type="number" x-model="filters.edadMin" placeholder="Mín" class="input-field text-xs py-1.5 px-3">
                            <input type="number" x-model="filters.edadMax" placeholder="Máx" class="input-field text-xs py-1.5 px-3">
                        </div>
                    </div>

                    <div class="filter-group">
                        <span class="filter-label">Tipo de Empleo</span>
                        <select x-model="filters.tipoEmpleo" class="select-field text-xs py-1.5">
                            <option value="">Todos</option>
                            <option value="Tiempo completo">Tiempo completo</option>
                            <option value="Medio tiempo">Medio tiempo</option>
                            <option value="Freelance">Freelance</option>
                            <option value="Contrato temporal">Contrato temporal</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <span class="filter-label">Modalidad</span>
                        <select x-model="filters.modalidad" class="select-field text-xs py-1.5">
                            <option value="">Todas</option>
                            <option value="Completo">100% Remoto</option>
                            <option value="Híbrido">Híbrido</option>
                            <option value="Parcial">Parcial</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <span class="filter-label">Tiempo Remoto</span>
                        <select x-model="filters.tiempoRemoto" class="select-field text-xs py-1.5">
                            <option value="">Todos</option>
                            <option value="Menos de 6 meses">&lt; 6 meses</option>
                            <option value="6-12 meses">6-12 meses</option>
                            <option value="1-2 años">1-2 años</option>
                            <option value="2-3 años">2-3 años</option>
                            <option value="Más de 3 años">&gt; 3 años</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <span class="filter-label">Actividad Física</span>
                        <select x-model="filters.actividadFisica" class="select-field text-xs py-1.5">
                            <option value="">Todas</option>
                            <option value="1">Muy baja</option>
                            <option value="2">Baja</option>
                            <option value="3">Moderada</option>
                            <option value="4">Alta</option>
                            <option value="5">Muy alta</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-2">
                        <button @click="applyFilters" class="btn-primary w-full text-sm py-2" :disabled="filterLoading">
                            <template x-if="filterLoading">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                            </template>
                            Aplicar Filtros
                        </button>
                        <button @click="clearFilters" class="text-xs text-gray-400 hover:text-gray-600 py-1.5 px-3 rounded-lg hover:bg-gray-100 transition-colors text-center" x-show="hasActiveFilters">
                            <svg class="w-3 h-3 inline mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            Limpiar filtros
                        </button>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Mobile sidebar --}}
        <div x-show="mobileSidebar" x-cloak class="fixed inset-0 z-50 lg:hidden">
            <div @click="mobileSidebar = false" class="absolute inset-0 bg-black/20 backdrop-blur-sm"></div>
            <div class="absolute left-0 top-0 bottom-0 w-72 bg-white shadow-xl" @click.stop>
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <span class="text-base font-bold text-gray-900">Filtros</span>
                    <button @click="mobileSidebar = false" class="text-gray-400 hover:text-gray-600 p-1 rounded-lg hover:bg-gray-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-4 overflow-y-auto h-[calc(100%-4rem)] space-y-5">
                    <div class="filter-group">
                        <span class="filter-label">Género</span>
                        <div class="space-y-1">
                            @foreach (['' => 'Todos', 'Masculino' => 'Masculino', 'Femenino' => 'Femenino', 'No binario' => 'No binario'] as $val => $label)
                                <label class="flex items-center gap-2 px-3 py-1.5 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors text-sm">
                                    <input type="radio" x-model="filters.genero" value="{{ $val }}" class="rounded-full border-gray-300 text-primary-600 focus:ring-primary-500/30">
                                    <span class="text-gray-600">{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="filter-group">
                        <span class="filter-label">Edad</span>
                        <div class="flex gap-2">
                            <input type="number" x-model="filters.edadMin" placeholder="Mín" class="input-field text-xs py-1.5 px-3">
                            <input type="number" x-model="filters.edadMax" placeholder="Máx" class="input-field text-xs py-1.5 px-3">
                        </div>
                    </div>
                    <div class="filter-group">
                        <span class="filter-label">Tipo de Empleo</span>
                        <select x-model="filters.tipoEmpleo" class="select-field text-xs py-1.5">
                            <option value="">Todos</option>
                            <option value="Tiempo completo">Tiempo completo</option>
                            <option value="Medio tiempo">Medio tiempo</option>
                            <option value="Freelance">Freelance</option>
                            <option value="Contrato temporal">Contrato temporal</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <span class="filter-label">Modalidad</span>
                        <select x-model="filters.modalidad" class="select-field text-xs py-1.5">
                            <option value="">Todas</option>
                            <option value="Completo">100% Remoto</option>
                            <option value="Híbrido">Híbrido</option>
                            <option value="Parcial">Parcial</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <span class="filter-label">Tiempo Remoto</span>
                        <select x-model="filters.tiempoRemoto" class="select-field text-xs py-1.5">
                            <option value="">Todos</option>
                            <option value="Menos de 6 meses">&lt; 6 meses</option>
                            <option value="6-12 meses">6-12 meses</option>
                            <option value="1-2 años">1-2 años</option>
                            <option value="2-3 años">2-3 años</option>
                            <option value="Más de 3 años">&gt; 3 años</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <span class="filter-label">Actividad Física</span>
                        <select x-model="filters.actividadFisica" class="select-field text-xs py-1.5">
                            <option value="">Todas</option>
                            <option value="1">Muy baja</option>
                            <option value="2">Baja</option>
                            <option value="3">Moderada</option>
                            <option value="4">Alta</option>
                            <option value="5">Muy alta</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <button @click="applyFilters; mobileSidebar = false" class="btn-primary w-full text-sm py-2">Aplicar Filtros</button>
                        <button @click="clearFilters; mobileSidebar = false" class="text-xs text-gray-400 hover:text-gray-600 py-1.5 px-3 rounded-lg hover:bg-gray-100 transition-colors text-center" x-show="hasActiveFilters">Limpiar filtros</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main area --}}
        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            {{-- Topbar --}}
            <header class="bg-white border-b border-gray-100 px-4 sm:px-6 lg:px-8 py-3 shrink-0">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <button @click="mobileSidebar = true" class="lg:hidden text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <div class="min-w-0">
                            <h1 class="text-lg font-semibold text-gray-900 truncate">Dashboard</h1>
                            <p class="text-xs text-gray-400" x-text="`${totalEncuestas} encuestas analizadas`"></p>
                        </div>
                        <span x-show="hasActiveFilters" x-cloak class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-primary-50 text-primary-700 text-[10px] font-medium">
                            <span x-text="activeFilterCount"></span> filtro<span x-show="activeFilterCount !== 1">s</span>
                        </span>
                    </div>

                    <div class="flex items-center gap-1.5 sm:gap-2">
                        {{-- Search --}}
                        <div class="relative" @click.outside="searchOpen = false">
                            <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 bg-gray-50 rounded-xl border border-transparent focus-within:border-primary-300 focus-within:bg-white transition-all">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input type="text" x-model="searchQuery" @input.debounce.300ms="doSearch" @focus="searchOpen = true"
                                    placeholder="Buscar variables, KPIs..." class="bg-transparent text-sm border-none outline-none w-32 sm:w-40 focus:w-48 transition-all placeholder-gray-400">
                            </div>
                            <div x-show="searchOpen && searchResults.length > 0" x-cloak
                                class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-gray-100 py-2 max-h-80 overflow-y-auto z-50">
                                <template x-for="(r, i) in searchResults" :key="i">
                                    <div class="px-4 py-2.5 hover:bg-gray-50 cursor-pointer transition-colors">
                                        <div class="flex items-center gap-2">
                                            <template x-if="r.type === 'variable'">
                                                <svg class="w-4 h-4 text-primary-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                            </template>
                                            <template x-if="r.type === 'filtro'">
                                                <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                                            </template>
                                            <template x-if="r.type === 'kpi'">
                                                <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                                            </template>
                                            <template x-if="r.type === 'grafico'">
                                                <svg class="w-4 h-4 text-purple-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                            </template>
                                            <template x-if="r.type === 'insight'">
                                                <svg class="w-4 h-4 text-cyan-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                                            </template>
                                            <template x-if="r.type === 'export' || r.type === 'export_csv'">
                                                <svg class="w-4 h-4 text-gray-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            </template>
                                            <template x-if="r.type === 'db_result'">
                                                <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                                            </template>
                                            <div class="min-w-0">
                                                <p class="text-sm font-medium text-gray-900 truncate" x-text="r.label"></p>
                                                <p class="text-xs text-gray-500 truncate" x-text="r.description"></p>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                            <div x-show="searchOpen && searchResults.length === 0 && searchQuery.length >= 2" x-cloak
                                class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-gray-100 py-6 text-center z-50">
                                <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <p class="text-sm text-gray-500">Sin resultados para "<span x-text="searchQuery"></span>"</p>
                            </div>
                        </div>

                        <button class="hidden sm:flex text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition-colors" @click="refreshData" title="Actualizar">
                            <svg class="w-4 h-4" :class="refreshing ? 'animate-spin' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </button>

                        <a href="{{ route('dashboard.export.csv') }}" class="hidden sm:flex text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition-colors" title="Exportar CSV">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </a>

                        <a href="{{ route('dashboard.export.pdf') }}" class="hidden sm:flex text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition-colors" title="Exportar PDF">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </a>

                        <div class="hidden sm:block w-px h-6 bg-gray-200"></div>

                        {{-- Notifications --}}
                        <div class="relative" @click.outside="notifOpen = false">
                            <button @click="notifOpen = !notifOpen; if(notifOpen) fetchNotifications()" class="text-gray-400 hover:text-gray-600 p-1.5 rounded-lg hover:bg-gray-100 transition-colors relative" title="Notificaciones">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                                <span x-show="notifCount > 0" x-cloak class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-red-500 text-white text-[9px] font-bold flex items-center justify-center" x-text="notifCount"></span>
                            </button>
                            <div x-show="notifOpen" x-cloak x-transition.duration.200
                                class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-xl shadow-lg border border-gray-100 max-h-96 overflow-y-auto z-50">
                                <div class="p-4 border-b border-gray-100 flex items-center justify-between sticky top-0 bg-white">
                                    <span class="text-sm font-semibold text-gray-900">Notificaciones</span>
                                    <button @click="markNotifRead" class="text-xs text-primary-600 hover:text-primary-700 font-medium">Marcar leídas</button>
                                </div>
                                <template x-if="notifications.length === 0">
                                    <div class="p-6 text-center">
                                        <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                        <p class="text-sm text-gray-500">Sin notificaciones</p>
                                    </div>
                                </template>
                                <template x-for="n in notifications" :key="n.id">
                                    <div class="px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-50 last:border-0" :class="!n.read ? 'bg-primary-50/30' : ''">
                                        <div class="flex items-start gap-3">
                                            <template x-if="n.type === 'info'">
                                                <div class="w-7 h-7 rounded-lg bg-blue-100 flex items-center justify-center shrink-0 mt-0.5">
                                                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                </div>
                                            </template>
                                            <template x-if="n.type === 'success'">
                                                <div class="w-7 h-7 rounded-lg bg-emerald-100 flex items-center justify-center shrink-0 mt-0.5">
                                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                </div>
                                            </template>
                                            <template x-if="n.type === 'warning'">
                                                <div class="w-7 h-7 rounded-lg bg-amber-100 flex items-center justify-center shrink-0 mt-0.5">
                                                    <svg class="w-3.5 h-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                                                </div>
                                            </template>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-sm font-medium text-gray-900" x-text="n.title"></p>
                                                <p class="text-xs text-gray-500 mt-0.5" x-text="n.message"></p>
                                                <p class="text-[10px] text-gray-400 mt-1" x-text="n.time"></p>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                        {{-- User avatar dropdown --}}
                        <div class="relative" @click.outside="userMenu = false">
                            <button @click="userMenu = !userMenu" class="flex items-center gap-2 pl-2 border-l border-gray-100 hover:bg-gray-50 rounded-xl p-1 transition-colors">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center text-white text-xs font-bold shadow-xs shrink-0">
                                    {{ substr(Auth::user()->name, 0, 2) }}
                                </div>
                                <div class="hidden sm:block text-left min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate max-w-[100px]">{{ Auth::user()->name }}</p>
                                    <p class="text-[10px] text-gray-400 capitalize leading-tight">{{ Auth::user()->role }}</p>
                                </div>
                                <svg class="hidden sm:block w-3 h-3 text-gray-400" :class="userMenu ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div x-show="userMenu" x-cloak x-transition.duration.200
                                class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-gray-100 py-1.5 z-50">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 capitalize">{{ Auth::user()->role }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    Mi Perfil
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors w-full text-left">
                                        <svg class="w-4 h-4 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                        Cerrar Sesión
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 overflow-y-auto scrollbar-thin">
                <div class="px-4 sm:px-6 lg:px-8 py-6 space-y-6">
                    {{-- Filter loading overlay --}}
                    <div x-show="filterLoading" x-cloak x-transition.opacity.duration.200 class="space-y-6">
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                            <template x-for="i in 6" :key="i">
                                <div class="bg-white rounded-2xl p-5">
                                    <div class="h-3 w-16 skeleton mb-3"></div>
                                    <div class="h-7 w-20 skeleton"></div>
                                </div>
                            </template>
                        </div>
                        <div class="grid lg:grid-cols-2 gap-6">
                            <template x-for="i in 2" :key="i">
                                <div class="bg-white rounded-2xl p-6"><div class="h-64 skeleton"></div></div>
                            </template>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div x-show="!filterLoading" x-transition.opacity.duration.200>
                        {{-- Tabs --}}
                        <div class="flex items-center gap-1.5 bg-white rounded-2xl p-1.5 mb-6 border border-gray-100 shadow-sm w-max max-w-full overflow-x-auto">
                            <button @click="currentTab = 'overview'" :class="currentTab === 'overview' ? 'tab-active' : 'tab-inactive'" class="tab-item">Vista General</button>
                            <button @click="currentTab = 'condiciones'" :class="currentTab === 'condiciones' ? 'tab-active' : 'tab-inactive'" class="tab-item">Condiciones</button>
                            <button @click="currentTab = 'fisica'" :class="currentTab === 'fisica' ? 'tab-active' : 'tab-inactive'" class="tab-item">Salud Física</button>
                            <button @click="currentTab = 'mental'" :class="currentTab === 'mental' ? 'tab-active' : 'tab-inactive'" class="tab-item">Salud Mental</button>
                        </div>

                        {{-- KPIs --}}
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
                            @php
                                $kpis = [
                                    ['label' => 'Horas Trabajo', 'key' => 'horas_promedio', 'suffix' => ' hrs', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'blue', 'trend' => 'up'],
                                    ['label' => 'Horas Pantalla', 'key' => 'horas_pantalla', 'suffix' => ' hrs', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'color' => 'purple', 'trend' => 'up'],
                                    ['label' => 'Dolor Cuello/Espalda', 'key' => 'dolor_cuello', 'suffix' => '/5', 'icon' => 'M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'red', 'trend' => 'down'],
                                    ['label' => 'Fatiga Visual', 'key' => 'fatiga_visual', 'suffix' => '/5', 'icon' => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'orange', 'trend' => 'down'],
                                    ['label' => 'Estrés Promedio', 'key' => 'estres_promedio', 'suffix' => '/5', 'icon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'rose', 'trend' => 'down'],
                                    ['label' => 'Satisfacción', 'key' => 'satisfaccion', 'suffix' => '/5', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'emerald', 'trend' => 'up'],
                                ];
                                $iconColors = ['blue' => 'text-blue-600', 'purple' => 'text-purple-600', 'red' => 'text-red-600', 'orange' => 'text-orange-600', 'rose' => 'text-rose-600', 'emerald' => 'text-emerald-600'];
                                $bgColors = ['blue' => 'bg-blue-50', 'purple' => 'bg-purple-50', 'red' => 'bg-red-50', 'orange' => 'bg-orange-50', 'rose' => 'bg-rose-50', 'emerald' => 'bg-emerald-50'];
                            @endphp
                            @foreach ($kpis as $kpi)
                                <div class="kpi-card">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="w-8 h-8 rounded-lg {{ $bgColors[$kpi['color']] }} flex items-center justify-center">
                                            <svg class="w-4 h-4 {{ $iconColors[$kpi['color']] }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $kpi['icon'] }}"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="kpi-value text-gray-900">
                                        <span x-text="Number(dashboardData.overview.kpi['{{ $kpi['key'] }}']).toFixed(1)">0</span>
                                        <span class="text-sm font-normal text-gray-400">{{ $kpi['suffix'] }}</span>
                                    </div>
                                    <div class="kpi-label">{{ $kpi['label'] }}</div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Overview Tab --}}
                        <div x-show="currentTab === 'overview'" x-cloak class="space-y-6">
                            <div class="grid lg:grid-cols-2 gap-6" id="overview-charts">
                                <div class="chart-container">
                                    <div class="chart-title">Ergonomía del Espacio de Trabajo</div>
                                    <div class="chart-subtitle">Distribución de evaluaciones ergonómicas</div>
                                    <div id="chart-ergonomia" class="h-72"></div>
                                </div>
                                <div class="chart-container">
                                    <div class="chart-title">Horas de Trabajo vs Estrés</div>
                                    <div class="chart-subtitle">Relación entre carga laboral y estrés percibido</div>
                                    <div id="chart-estres-horas" class="h-72"></div>
                                </div>
                            </div>
                            <div class="grid lg:grid-cols-2 gap-6">
                                <div class="chart-container">
                                    <div class="chart-title">Bienestar Emocional</div>
                                    <div class="chart-subtitle">Promedio de indicadores de salud mental</div>
                                    <div id="chart-bienestar" class="h-72"></div>
                                </div>
                                <div class="chart-container">
                                    <div class="chart-title">Principales Molestias Físicas</div>
                                    <div class="chart-subtitle">Frecuencia de síntomas reportados</div>
                                    <div id="chart-molestias" class="h-72"></div>
                                </div>
                            </div>

                            {{-- Insights --}}
                            <div class="chart-container">
                                <div class="flex items-center gap-2 mb-5">
                                    <svg class="w-5 h-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                    </svg>
                                    <span class="chart-title mb-0">Hallazgos Principales</span>
                                </div>
                                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                    <template x-for="insight in dashboardData.overview.insights" :key="insight.title">
                                        <div class="flex items-start gap-3 p-4 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors">
                                            <div class="w-8 h-8 rounded-lg bg-primary-100 flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900" x-text="insight.title"></p>
                                                <p class="text-xs text-gray-500 mt-0.5 leading-relaxed" x-text="insight.text"></p>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>

                        {{-- Condiciones Tab --}}
                        <div x-show="currentTab === 'condiciones'" x-cloak class="space-y-6">
                            <div class="grid lg:grid-cols-2 gap-6">
                                <div class="chart-container">
                                    <div class="chart-title">Condiciones del Teletrabajo</div>
                                    <div class="chart-subtitle">Evaluación promedio por variable</div>
                                    <div id="chart-condiciones" class="h-80"></div>
                                </div>
                                <div class="chart-container">
                                    <div class="chart-title">Distribución de Pausas Activas</div>
                                    <div class="chart-subtitle">Frecuencia de realización de pausas</div>
                                    <div id="chart-pausas" class="h-80"></div>
                                </div>
                            </div>
                            <div class="grid lg:grid-cols-2 gap-6">
                                <div class="chart-container">
                                    <div class="chart-title">Ruido Ambiental</div>
                                    <div class="chart-subtitle">Impacto del ruido en la concentración</div>
                                    <div id="chart-ruido" class="h-72"></div>
                                </div>
                                <div class="chart-container">
                                    <div class="chart-title">Iluminación del Espacio</div>
                                    <div class="chart-subtitle">Calidad de iluminación reportada</div>
                                    <div id="chart-iluminacion" class="h-72"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Salud Física Tab --}}
                        <div x-show="currentTab === 'fisica'" x-cloak class="space-y-6">
                            <div class="grid lg:grid-cols-2 gap-6">
                                <div class="chart-container">
                                    <div class="chart-title">Molestias Físicas</div>
                                    <div class="chart-subtitle">Nivel promedio de molestias reportadas</div>
                                    <div id="chart-molestias-fisicas" class="h-80"></div>
                                </div>
                                <div class="chart-container">
                                    <div class="chart-title">Sedentarismo</div>
                                    <div class="chart-subtitle">Distribución de niveles de sedentarismo</div>
                                    <div id="chart-sedentarismo" class="h-80"></div>
                                </div>
                            </div>
                            <div class="grid lg:grid-cols-2 gap-6">
                                <div class="chart-container">
                                    <div class="chart-title">Actividad Física</div>
                                    <div class="chart-subtitle">Frecuencia de actividad física</div>
                                    <div id="chart-actividad" class="h-72"></div>
                                </div>
                                <div class="chart-container">
                                    <div class="chart-title">Calidad del Sueño</div>
                                    <div class="chart-subtitle">Distribución de calidad de sueño</div>
                                    <div id="chart-sueno" class="h-72"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Salud Mental Tab --}}
                        <div x-show="currentTab === 'mental'" x-cloak class="space-y-6">
                            <div class="grid lg:grid-cols-2 gap-6">
                                <div class="chart-container">
                                    <div class="chart-title">Heatmap de Correlación</div>
                                    <div class="chart-subtitle">Relación entre variables de salud mental</div>
                                    <div id="chart-heatmap" class="h-80"></div>
                                </div>
                                <div class="chart-container">
                                    <div class="chart-title">Distribución de Estrés</div>
                                    <div class="chart-subtitle">Niveles de estrés reportados</div>
                                    <div id="chart-estres" class="h-80"></div>
                                </div>
                            </div>
                            <div class="grid lg:grid-cols-2 gap-6">
                                <div class="chart-container">
                                    <div class="chart-title">Niveles de Ansiedad</div>
                                    <div class="chart-subtitle">Distribución de ansiedad</div>
                                    <div id="chart-ansiedad" class="h-72"></div>
                                </div>
                                <div class="chart-container">
                                    <div class="chart-title">Satisfacción Laboral</div>
                                    <div class="chart-subtitle">Niveles de satisfacción reportados</div>
                                    <div id="chart-satisfaccion" class="h-72"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Summary Table --}}
                        <div class="chart-container mt-6">
                            <div class="flex items-center justify-between mb-4">
                                <div class="chart-title mb-0">Resumen de Variables</div>
                                <span class="text-xs text-gray-400" x-text="`${totalEncuestas} registros`"></span>
                            </div>
                            <div class="overflow-x-auto -mx-6 px-6">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="border-b border-gray-100">
                                            <th class="text-left py-3 px-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Variable</th>
                                            <th class="text-left py-3 px-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Promedio</th>
                                            <th class="text-left py-3 px-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Estado</th>
                                            <th class="text-left py-3 px-3 text-[11px] font-semibold text-gray-500 uppercase tracking-wider w-32">Progreso</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="row in tableRows" :key="row.variable">
                                            <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                                                <td class="py-3 px-3 font-medium text-gray-900" x-text="row.variable"></td>
                                                <td class="py-3 px-3 text-gray-600" x-text="`${Number(row.promedio).toFixed(1)} / 5.0`"></td>
                                                <td class="py-3 px-3">
                                                    <span class="badge" :class="{
                                                        'bg-red-50 text-red-700': row.badge === 'red',
                                                        'bg-orange-50 text-orange-700': row.badge === 'orange',
                                                        'bg-emerald-50 text-emerald-700': row.badge === 'green',
                                                        'bg-blue-50 text-blue-700': row.badge === 'blue',
                                                    }" x-text="row.estado"></span>
                                                </td>
                                                <td class="py-3 px-3">
                                                    <div class="progress-bar w-24">
                                                        <div class="progress-fill" :style="`width: ${(row.promedio / 5) * 100}%`"></div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    @push('scripts')
    <script>
        function dashboardApp() {
            return {
                currentTab: 'overview',
                filterLoading: false,
                refreshing: false,
                mobileSidebar: false,

                totalEncuestas: {{ $totalEncuestas }},

                // Initial dashboard data (injected from Blade, used for first render)
                dashboardData: JSON.parse('{!! $dashboardJson !!}'),

                // Table rows computed from dashboardData
                get tableRows() {
                    const k = this.dashboardData.overview.kpi;
                    if (!k) return [];
                    return [
                        { variable: 'Estrés', promedio: k.estres_promedio, badge: k.estres_promedio > 3 ? 'red' : 'orange', estado: k.estres_promedio > 3 ? 'Alto' : 'Moderado' },
                        { variable: 'Fatiga Visual', promedio: k.fatiga_visual, badge: k.fatiga_visual > 3 ? 'red' : 'orange', estado: k.fatiga_visual > 3 ? 'Alto' : 'Moderado' },
                        { variable: 'Dolor Cuello/Espalda', promedio: k.dolor_cuello, badge: k.dolor_cuello > 3 ? 'red' : 'orange', estado: k.dolor_cuello > 3 ? 'Alto' : 'Moderado' },
                        { variable: 'Satisfacción Laboral', promedio: k.satisfaccion, badge: k.satisfaccion >= 3.5 ? 'green' : 'blue', estado: k.satisfaccion >= 3.5 ? 'Buena' : 'Regular' },
                        { variable: 'Horas Trabajo', promedio: k.horas_promedio, badge: k.horas_promedio > 8 ? 'red' : 'green', estado: k.horas_promedio > 8 ? 'Elevado' : 'Normal' },
                        { variable: 'Horas Pantalla', promedio: k.horas_pantalla, badge: k.horas_pantalla > 6 ? 'red' : 'green', estado: k.horas_pantalla > 6 ? 'Elevado' : 'Normal' },
                    ];
                },

                // Active filters tracking
                get hasActiveFilters() {
                    return Object.values(this.filters).some(v => v !== '' && v !== null && v !== undefined);
                },
                get activeFilterCount() {
                    return Object.values(this.filters).filter(v => v !== '' && v !== null && v !== undefined).length;
                },

                // Search
                searchQuery: '',
                searchOpen: false,
                searchResults: [],
                doSearch() {
                    const q = this.searchQuery.trim();
                    if (q.length < 2) { this.searchResults = []; return; }
                    fetch('{{ route('dashboard.search') }}?q=' + encodeURIComponent(q))
                        .then(r => r.json())
                        .then(data => { this.searchResults = data; this.searchOpen = true; })
                        .catch(() => { this.searchResults = []; });
                },

                // Notifications
                notifOpen: false,
                notifications: [],
                notifCount: 0,
                fetchNotifications() {
                    fetch('{{ route('dashboard.notifications') }}')
                        .then(r => r.json())
                        .then(data => {
                            this.notifications = data.notifications;
                            this.notifCount = data.unread_count;
                        })
                        .catch(() => {});
                },
                markNotifRead() {
                    fetch('{{ route('dashboard.notifications.read') }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                    }).then(() => { this.notifCount = 0; });
                },

                // User menu
                userMenu: false,

                // Filters
                defaultFilters: { genero: '', edadMin: '', edadMax: '', tipoEmpleo: '', modalidad: '', tiempoRemoto: '', actividadFisica: '' },
                filters: { genero: '', edadMin: '', edadMax: '', tipoEmpleo: '', modalidad: '', tiempoRemoto: '', actividadFisica: '' },

                // Track chart instances for cleanup
                chartInstances: [],

                applyFilters() {
                    this.filterLoading = true;
                    this.destroyCharts();

                    fetch('{{ route('dashboard.filtered-data') }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            genero: this.filters.genero,
                            edad_min: this.filters.edadMin,
                            edad_max: this.filters.edadMax,
                            tipo_empleo: this.filters.tipoEmpleo,
                            modalidad: this.filters.modalidad,
                            tiempo_remoto: this.filters.tiempoRemoto,
                            actividad_fisica: this.filters.actividadFisica,
                        }),
                    })
                    .then(r => r.json())
                    .then(data => {
                        this.dashboardData = data;
                        this.totalEncuestas = data.totalEncuestas || data.overview?.total_encuestas || 0;
                        this.filterLoading = false;
                        this.$nextTick(() => this.renderCharts());
                    })
                    .catch(() => {
                        this.filterLoading = false;
                    });
                },

                clearFilters() {
                    this.filters = { ...this.defaultFilters };
                    this.applyFilters();
                },

                refreshData() {
                    this.refreshing = true;
                    setTimeout(() => window.location.reload(), 400);
                },

                destroyCharts() {
                    this.chartInstances.forEach(chart => {
                        if (chart && chart.destroy) chart.destroy();
                    });
                    this.chartInstances = [];
                },

                renderChart(id, data, opts = {}) {
                    const el = document.getElementById(id);
                    if (!el) return;
                    if (!data || !data.length) {
                        el.innerHTML = `<div class="flex items-center justify-center h-full text-gray-400 text-sm">Sin datos disponibles</div>`;
                        return;
                    }
                    const chartOpts = {
                        chart: { type: 'bar', toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
                        colors: ['#2563eb', '#7c3aed', '#f59e0b', '#ef4444', '#10b981'],
                        plotOptions: { bar: { borderRadius: 6, columnWidth: '60%' } },
                        grid: { borderColor: '#f1f5f9', strokeDashArray: 3 },
                        dataLabels: { enabled: false },
                        xaxis: { labels: { style: { colors: '#94a3b8', fontSize: '11px' } } },
                        yaxis: { labels: { style: { colors: '#94a3b8', fontSize: '11px' } } },
                        tooltip: { y: { formatter: (v) => typeof v === 'number' ? v.toFixed(1) : v }, theme: 'light', style: { fontFamily: 'Inter, sans-serif' } },
                    };

                    const cats = opts.catKey ? data.map(d => d[opts.catKey]) : data.map(d => d.value || 'N/A');
                    const vals = opts.key ? data.map(d => d[opts.key]) : data.map(d => d.total);

                    try {
                        const chart = new ApexCharts(el, {
                            ...chartOpts,
                            series: [{ name: opts.seriesName || 'Datos', data: vals }],
                            xaxis: { ...chartOpts.xaxis, categories: cats },
                            plotOptions: {
                                bar: { borderRadius: 6, horizontal: opts.horizontal || false, columnWidth: '60%', distributed: true }
                            },
                            colors: [opts.color || '#2563eb'],
                            ...(opts.type === 'line' ? { chart: { ...chartOpts.chart, type: 'line' }, stroke: { curve: 'smooth', width: 3 }, markers: { size: 5 } } : {}),
                        });
                        chart.render();
                        this.chartInstances.push(chart);
                    } catch(e) {
                        el.innerHTML = `<div class="flex items-center justify-center h-full text-gray-400 text-sm">Error al cargar gráfico</div>`;
                    }
                },

                renderCharts() {
                    const d = this.dashboardData;
                    if (!d) return;

                    this.renderChart('chart-ergonomia', d.condiciones?.ergonomia, { color: '#3b82f6' });
                    this.renderChart('chart-bienestar', d.overview?.bienestar, { color: '#7c3aed', key: 'promedio', catKey: 'nombre', seriesName: 'Promedio' });
                    this.renderChart('chart-molestias', d.overview?.molestias, { color: '#f59e0b', horizontal: true, key: 'promedio', catKey: 'nombre', seriesName: 'Promedio' });
                    this.renderChart('chart-condiciones', d.condiciones?.condiciones, { color: '#2563eb', key: 'promedio', catKey: 'nombre', seriesName: 'Promedio' });
                    this.renderChart('chart-pausas', d.condiciones?.pausas, { color: '#8b5cf6' });
                    this.renderChart('chart-ruido', d.condiciones?.ruido, { color: '#f59e0b' });
                    this.renderChart('chart-iluminacion', d.condiciones?.iluminacion, { color: '#06b6d4' });
                    this.renderChart('chart-sedentarismo', d.saludFisica?.sedentarismo, { color: '#ef4444' });
                    this.renderChart('chart-actividad', d.saludFisica?.actividad_fisica, { color: '#10b981' });
                    this.renderChart('chart-sueno', d.saludFisica?.calidad_sueno, { color: '#6366f1' });
                    this.renderChart('chart-estres', d.saludMental?.estres, { color: '#ef4444' });
                    this.renderChart('chart-ansiedad', d.saludMental?.ansiedad, { color: '#8b5cf6' });
                    this.renderChart('chart-satisfaccion', d.saludMental?.satisfaccion, { color: '#10b981' });
                    this.renderChart('chart-molestias-fisicas', d.saludFisica?.molestias, { color: '#f59e0b', horizontal: true, key: 'promedio', catKey: 'nombre', seriesName: 'Promedio' });

                    // Estres vs Horas (line)
                    const estresHoras = d.overview?.estres_por_horas;
                    const eH = document.getElementById('chart-estres-horas');
                    if (eH) {
                        if (!estresHoras || !estresHoras.length) {
                            eH.innerHTML = `<div class="flex items-center justify-center h-full text-gray-400 text-sm">Sin datos disponibles</div>`;
                        } else {
                            try {
                                const chartOpts = {
                                    chart: { type: 'bar', toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
                                    grid: { borderColor: '#f1f5f9', strokeDashArray: 3 },
                                    dataLabels: { enabled: false },
                                    xaxis: { labels: { style: { colors: '#94a3b8', fontSize: '11px' } } },
                                    yaxis: { labels: { style: { colors: '#94a3b8', fontSize: '11px' } } },
                                };
                                const chart = new ApexCharts(eH, {
                                    ...chartOpts,
                                    chart: { ...chartOpts.chart, type: 'line' },
                                    series: [{ name: 'Estrés Promedio', data: estresHoras.map(d => Number(d.promedio_estres)) }],
                                    xaxis: { ...chartOpts.xaxis, categories: estresHoras.map(d => d.horas_trabajo + 'h') },
                                    stroke: { curve: 'smooth', width: 3 },
                                    colors: ['#ef4444'],
                                    markers: { size: 5, colors: ['#fff'], strokeColors: '#ef4444', strokeWidth: 2 },
                                    tooltip: { y: { formatter: (v) => v.toFixed(1) + ' / 5' }, theme: 'light' },
                                });
                                chart.render();
                                this.chartInstances.push(chart);
                            } catch(e) {
                                eH.innerHTML = `<div class="flex items-center justify-center h-full text-gray-400 text-sm">Error al cargar gráfico</div>`;
                            }
                        }
                    }

                    // Heatmap
                    const heatmap = d.saludMental?.heatmap;
                    const hm = document.getElementById('chart-heatmap');
                    if (hm) {
                        if (!heatmap || !heatmap.length || !heatmap[0]) {
                            hm.innerHTML = `<div class="flex items-center justify-center h-full text-gray-400 text-sm">Sin datos disponibles para correlación</div>`;
                        } else {
                            try {
                                const keys = Object.keys(heatmap[0]).filter(k => k !== 'name');
                                const series = keys.map(key => ({
                                    name: key,
                                    data: heatmap.map(row => ({ x: row.name, y: row[key] }))
                                }));
                                const chart = new ApexCharts(hm, {
                                    chart: { type: 'heatmap', toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
                                    series,
                                    colors: ['#dbeafe', '#93c5fd', '#60a5fa', '#3b82f6', '#2563eb', '#1d4ed8'],
                                    dataLabels: { enabled: true, style: { fontSize: '10px', colors: ['#fff'] } },
                                    grid: { borderColor: '#f1f5f9' },
                                    xaxis: { labels: { style: { colors: '#94a3b8', fontSize: '10px' }, rotate: -45 } },
                                    yaxis: { labels: { style: { colors: '#94a3b8', fontSize: '10px' } } },
                                    plotOptions: { heatmap: { radius: 4, enableShades: true } },
                                    tooltip: { y: { formatter: (v) => v.toFixed(1) }, theme: 'light' },
                                });
                                chart.render();
                                this.chartInstances.push(chart);
                            } catch(e) {
                                hm.innerHTML = `<div class="flex items-center justify-center h-full text-gray-400 text-sm">Error al cargar heatmap</div>`;
                            }
                        }
                    }
                },

                init() {
                    this.$nextTick(() => this.renderCharts());
                }
            }
        }
    </script>
    @endpush
</x-app-layout>
