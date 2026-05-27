<x-guest-layout>
    <div x-data="{ show: false }" x-init="setTimeout(() => show = true, 100)" class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-md w-full text-center">
            <div class="card p-10" x-show="show" x-transition.duration.500>
                {{-- Animated Checkmark --}}
                <div class="relative mx-auto mb-6 w-16 h-16">
                    <svg class="w-16 h-16" viewBox="0 0 64 64" fill="none">
                        <circle cx="32" cy="32" r="28" stroke="#10b981" stroke-width="3"
                            :style="show ? 'stroke-dasharray: 176; stroke-dashoffset: 0; transition: stroke-dashoffset 0.6s ease-out;' : 'stroke-dasharray: 176; stroke-dashoffset: 176;'" />
                        <path d="M20 32l8 8 16-16" stroke="#10b981" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"
                            :style="show ? 'stroke-dasharray: 48; stroke-dashoffset: 0; transition: stroke-dashoffset 0.4s ease-out 0.3s;' : 'stroke-dasharray: 48; stroke-dashoffset: 48;'" />
                    </svg>
                </div>

                {{-- Confetti --}}
                <template x-if="show">
                    <div class="absolute inset-0 pointer-events-none overflow-hidden rounded-2xl" aria-hidden="true">
                        @for ($i = 0; $i < 12; $i++)
                            <div class="absolute w-2 h-2 rounded-full opacity-0"
                                style="left: {{ rand(10, 90) }}%; top: -5px; background: {{ ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'][rand(0, 5)] }}; animation: confetti-fall {{ 1.5 + rand(0, 10) / 10 }}s ease-out {{ rand(0, 5) / 10 }}s forwards;"></div>
                        @endfor
                    </div>
                </template>

                <h1 class="text-2xl font-bold text-gray-900 mb-2">¡Encuesta Completada!</h1>
                <p class="text-gray-500 mb-6">Gracias por participar en esta investigación. Tus respuestas contribuirán a entender mejor el impacto del teletrabajo en la salud.</p>
                <a href="/" class="btn-secondary inline-flex items-center justify-center w-full sm:w-auto px-8 py-2.5">
                    Volver al inicio
                </a>
            </div>
        </div>
    </div>

    <style>
        @keyframes confetti-fall {
            0% { transform: translateY(0) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            100% { transform: translateY(400px) rotate(720deg); opacity: 0; }
        }
    </style>
</x-guest-layout>
