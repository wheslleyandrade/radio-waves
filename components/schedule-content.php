<!-- Hero Section -->
<section class="relative hero-gradient overflow-hidden pt-20">
    <div class="absolute inset-0 bg-black/10"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
    
    <div class="container-fluid relative z-10 py-16 sm:py-20 md:py-24 lg:py-28 text-center">
        <div class="max-w-4xl mx-auto animate-fade-in-up">
            <h1 class="text-white text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-black leading-tight tracking-tight drop-shadow-lg mb-6">
                Programação
            </h1>
            <p class="text-white/90 text-lg sm:text-xl md:text-2xl font-medium max-w-2xl mx-auto">
                Confira nossa grade de programas e horÃ Â¡rios
            </p>
        </div>
    </div>
</section>

<!-- Filtro de Dias -->
<section class="bg-white border-b border-gray-200 sticky top-20 z-40">
    <div class="container-fluid py-6">
        <div class="flex gap-2 overflow-x-auto pb-2 scrollbar-hide">
            <button class="day-filter active px-6 py-3 rounded-full font-semibold text-sm whitespace-nowrap transition-all" data-day="all">
                Todos
            </button>
            <button class="day-filter px-6 py-3 rounded-full font-semibold text-sm whitespace-nowrap transition-all" data-day="segunda">
                Segunda
            </button>
            <button class="day-filter px-6 py-3 rounded-full font-semibold text-sm whitespace-nowrap transition-all" data-day="terca">
                TerÃ Â§a
            </button>
            <button class="day-filter px-6 py-3 rounded-full font-semibold text-sm whitespace-nowrap transition-all" data-day="quarta">
                Quarta
            </button>
            <button class="day-filter px-6 py-3 rounded-full font-semibold text-sm whitespace-nowrap transition-all" data-day="quinta">
                Quinta
            </button>
            <button class="day-filter px-6 py-3 rounded-full font-semibold text-sm whitespace-nowrap transition-all" data-day="sexta">
                Sexta
            </button>
            <button class="day-filter px-6 py-3 rounded-full font-semibold text-sm whitespace-nowrap transition-all" data-day="sabado">
                SÃ Â¡bado
            </button>
            <button class="day-filter px-6 py-3 rounded-full font-semibold text-sm whitespace-nowrap transition-all" data-day="domingo">
                Domingo
            </button>
        </div>
    </div>
</section>

<!-- Grade de Programação -->
<section class="bg-gray-50 py-16 sm:py-20 md:py-24">
    <div class="container-fluid">
        <div class="max-w-6xl mx-auto">
            
            <!-- Segunda-feira -->
            <div class="mb-12 fade-in-scroll program-day" data-day="segunda">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-3 h-3 bg-blue-600 rounded-full"></span>
                    Segunda-feira
                </h2>
                <div class="space-y-4">
                    <!-- Programa 1 -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                        <div class="flex flex-col md:flex-row md:items-start gap-6">
                            <div class="flex-shrink-0">
                                <div class="w-24 h-24 bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">06:00</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-1">Amanhecer Musical</h3>
                                        <p class="text-sm text-gray-500">06:00 - 10:00</p>
                                    </div>
                                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">AO VIVO</span>
                                </div>
                                <p class="text-gray-600 mb-4">
                                    Comece o dia com as melhores músicas para energizar sua manhÃ Â£. Sucessos nacionais e internacionais.
                                </p>
                                <div class="flex items-center gap-3">
                                    <img src="https://via.placeholder.com/40/1e3a8a/ffffff?text=DJ" alt="DJ" class="w-10 h-10 rounded-full bg-gray-200">
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm">DJ Marcus Silva</p>
                                        <p class="text-xs text-gray-500">Apresentador</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Programa 2 -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                        <div class="flex flex-col md:flex-row md:items-start gap-6">
                            <div class="flex-shrink-0">
                                <div class="w-24 h-24 bg-gradient-to-br from-purple-600 to-purple-800 rounded-xl flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">10:00</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-1">Pausa para o Café</h3>
                                        <p class="text-sm text-gray-500">10:00 - 12:00</p>
                                    </div>
                                </div>
                                <p class="text-gray-600 mb-4">
                                    MÃ Âºsicas relaxantes e agradÃ Â¡veis para acompanhar sua pausa. O melhor do pop, jazz e bossa nova.
                                </p>
                                <div class="flex items-center gap-3">
                                    <img src="https://via.placeholder.com/40/8b5cf6/ffffff?text=DJ" alt="DJ" class="w-10 h-10 rounded-full bg-gray-200">
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm">Ana Costa</p>
                                        <p class="text-xs text-gray-500">Apresentadora</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Programa 3 -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                        <div class="flex flex-col md:flex-row md:items-start gap-6">
                            <div class="flex-shrink-0">
                                <div class="w-24 h-24 bg-gradient-to-br from-green-600 to-green-800 rounded-xl flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">14:00</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-1">Tarde Vibrante</h3>
                                        <p class="text-sm text-gray-500">14:00 - 18:00</p>
                                    </div>
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">AO VIVO</span>
                                </div>
                                <p class="text-gray-600 mb-4">
                                    Energia total com os maiores hits do momento. Rock, pop, eletrÃ Â´nica e muito mais.
                                </p>
                                <div class="flex items-center gap-3">
                                    <img src="https://via.placeholder.com/40/10b981/ffffff?text=DJ" alt="DJ" class="w-10 h-10 rounded-full bg-gray-200">
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm">Pedro Santos</p>
                                        <p class="text-xs text-gray-500">Apresentador</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Programa 4 -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                        <div class="flex flex-col md:flex-row md:items-start gap-6">
                            <div class="flex-shrink-0">
                                <div class="w-24 h-24 bg-gradient-to-br from-red-600 to-red-800 rounded-xl flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">18:00</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-1">ConexÃ Â£o Noite</h3>
                                        <p class="text-sm text-gray-500">18:00 - 22:00</p>
                                    </div>
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">AO VIVO</span>
                                </div>
                                <p class="text-gray-600 mb-4">
                                    Relaxe apÃ Â³s um dia de trabalho com uma seleÃ Â§Ã Â£o especial de músicas romÃ Â¢nticas e tranquilas.
                                </p>
                                <div class="flex items-center gap-3">
                                    <img src="https://via.placeholder.com/40/dc2626/ffffff?text=DJ" alt="DJ" class="w-10 h-10 rounded-full bg-gray-200">
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm">Julia Mendes</p>
                                        <p class="text-xs text-gray-500">Apresentadora</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Programa 5 -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                        <div class="flex flex-col md:flex-row md:items-start gap-6">
                            <div class="flex-shrink-0">
                                <div class="w-24 h-24 bg-gradient-to-br from-indigo-600 to-indigo-800 rounded-xl flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">22:00</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-1">Madrugada Waves</h3>
                                        <p class="text-sm text-gray-500">22:00 - 06:00</p>
                                    </div>
                                </div>
                                <p class="text-gray-600 mb-4">
                                    Programação automÃ Â¡tica com o melhor da música internacional para embalar sua madrugada.
                                </p>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-indigo-600">
                                            <path d="M19.5 6h-15v9h15V6z" />
                                            <path fill-rule="evenodd" d="M3.375 3C2.339 3 1.5 3.84 1.5 4.875v11.25C1.5 17.16 2.34 18 3.375 18H9.75v1.5H6A.75.75 0 006 21h12a.75.75 0 000-1.5h-3.75V18h6.375c1.035 0 1.875-.84 1.875-1.875V4.875C22.5 3.839 21.66 3 20.625 3H3.375zm0 13.5h17.25a.375.375 0 00.375-.375V4.875a.375.375 0 00-.375-.375H3.375A.375.375 0 003 4.875v11.25c0 .207.168.375.375.375z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm">AutomÃ Â¡tico</p>
                                        <p class="text-xs text-gray-500">Sistema</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- TerÃ Â§a a Quinta (mesmo formato) -->
            <div class="mb-12 fade-in-scroll program-day hidden" data-day="terca">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-3 h-3 bg-purple-600 rounded-full"></span>
                    TerÃ Â§a-feira
                </h2>
                <div class="bg-white rounded-xl p-8 text-center">
                    <p class="text-gray-600 text-lg">Mesma programaÃ Â§Ã Â£o de Segunda-feira</p>
                </div>
            </div>
            
            <div class="mb-12 fade-in-scroll program-day hidden" data-day="quarta">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-3 h-3 bg-green-600 rounded-full"></span>
                    Quarta-feira
                </h2>
                <div class="bg-white rounded-xl p-8 text-center">
                    <p class="text-gray-600 text-lg">Mesma programaÃ Â§Ã Â£o de Segunda-feira</p>
                </div>
            </div>
            
            <div class="mb-12 fade-in-scroll program-day hidden" data-day="quinta">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-3 h-3 bg-yellow-600 rounded-full"></span>
                    Quinta-feira
                </h2>
                <div class="bg-white rounded-xl p-8 text-center">
                    <p class="text-gray-600 text-lg">Mesma programaÃ Â§Ã Â£o de Segunda-feira</p>
                </div>
            </div>
            
            <!-- Sexta-feira -->
            <div class="mb-12 fade-in-scroll program-day hidden" data-day="sexta">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-3 h-3 bg-orange-600 rounded-full"></span>
                    Sexta-feira
                </h2>
                <div class="space-y-4">
                    <!-- Programa Especial Sexta -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow border-2 border-orange-500">
                        <div class="flex flex-col md:flex-row md:items-start gap-6">
                            <div class="flex-shrink-0">
                                <div class="w-24 h-24 bg-gradient-to-br from-orange-600 to-orange-800 rounded-xl flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">20:00</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-1">Sexta da Festa 🎉</h3>
                                        <p class="text-sm text-gray-500">20:00 - 02:00</p>
                                    </div>
                                    <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-semibold">ESPECIAL</span>
                                </div>
                                <p class="text-gray-600 mb-4">
                                    Comece o fim de semana com muita música para danÃ Â§ar! Os maiores sucessos de todas as épocas.
                                </p>
                                <div class="flex items-center gap-3">
                                    <img src="https://via.placeholder.com/40/f97316/ffffff?text=DJ" alt="DJ" class="w-10 h-10 rounded-full bg-gray-200">
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm">DJ Marcus Silva</p>
                                        <p class="text-xs text-gray-500">Apresentador</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- SÃ Â¡bado -->
            <div class="mb-12 fade-in-scroll program-day hidden" data-day="sabado">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-3 h-3 bg-red-600 rounded-full"></span>
                    SÃ Â¡bado
                </h2>
                <div class="space-y-4">
                    <!-- Programa Especial SÃ Â¡bado -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow border-2 border-red-500">
                        <div class="flex flex-col md:flex-row md:items-start gap-6">
                            <div class="flex-shrink-0">
                                <div class="w-24 h-24 bg-gradient-to-br from-red-600 to-red-800 rounded-xl flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">10:00</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-1">SÃ Â¡bado Total 🎸</h3>
                                        <p class="text-sm text-gray-500">10:00 - 14:00</p>
                                    </div>
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">ESPECIAL</span>
                                </div>
                                <p class="text-gray-600 mb-4">
                                    Programação especial de sÃ Â¡bado com os maiores clÃ Â¡ssicos do rock nacional e internacional.
                                </p>
                                <div class="flex items-center gap-3">
                                    <img src="https://via.placeholder.com/40/dc2626/ffffff?text=DJ" alt="DJ" class="w-10 h-10 rounded-full bg-gray-200">
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm">Pedro Santos</p>
                                        <p class="text-xs text-gray-500">Apresentador</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Domingo -->
            <div class="mb-12 fade-in-scroll program-day hidden" data-day="domingo">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 flex items-center gap-3">
                    <span class="w-3 h-3 bg-pink-600 rounded-full"></span>
                    Domingo
                </h2>
                <div class="space-y-4">
                    <!-- Programa Especial Domingo -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow border-2 border-pink-500">
                        <div class="flex flex-col md:flex-row md:items-start gap-6">
                            <div class="flex-shrink-0">
                                <div class="w-24 h-24 bg-gradient-to-br from-pink-600 to-pink-800 rounded-xl flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">08:00</span>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h3 class="text-xl font-bold text-gray-900 mb-1">Domingo Relax âËœâ€¢</h3>
                                        <p class="text-sm text-gray-500">08:00 - 12:00</p>
                                    </div>
                                    <span class="bg-pink-100 text-pink-700 px-3 py-1 rounded-full text-xs font-semibold">ESPECIAL</span>
                                </div>
                                <p class="text-gray-600 mb-4">
                                    Comece seu domingo com tranquilidade. MPB, bossa nova e música instrumental para relaxar.
                                </p>
                                <div class="flex items-center gap-3">
                                    <img src="https://via.placeholder.com/40/ec4899/ffffff?text=DJ" alt="DJ" class="w-10 h-10 rounded-full bg-gray-200">
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm">Ana Costa</p>
                                        <p class="text-xs text-gray-500">Apresentadora</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="relative hero-gradient overflow-hidden">
    <div class="absolute inset-0 bg-black/10"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
    
    <div class="container-fluid relative z-10 py-16 sm:py-20 md:py-24 text-center">
        <div class="max-w-3xl mx-auto">
            <h2 class="text-white text-3xl sm:text-4xl md:text-5xl font-bold mb-6">
                NÃ Â£o Perca Nenhum Programa!
            </h2>
            <p class="text-white/90 text-lg sm:text-xl mb-8 max-w-2xl mx-auto">
                Sintonize agora e aproveite nossa programaÃ Â§Ã Â£o 24 horas por dia
            </p>
            <a href="index.html" class="inline-block bg-white text-blue-900 px-8 py-4 rounded-full font-bold text-lg hover:bg-gray-100 transition-colors shadow-xl">
                Ouvir Agora
            </a>
        </div>
    </div>
</section>

<style>
    .day-filter {
        background: white;
        color: #4b5563;
        border: 2px solid #e5e7eb;
    }
    
    .day-filter:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
    }
    
    .day-filter.active {
        background: #1e3a8a;
        color: white;
        border-color: #1e3a8a;
    }
    
    .scrollbar-hide::-webkit-scrollbar {
        display: none;
    }
    
    .scrollbar-hide {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<script>
    // Filtro de dias
    const dayFilters = document.querySelectorAll('.day-filter');
    const programDays = document.querySelectorAll('.program-day');
    
    dayFilters.forEach(filter => {
        filter.addEventListener('click', () => {
            const selectedDay = filter.dataset.day;
            
            // Atualizar botÃ Âµes ativos
            dayFilters.forEach(btn => btn.classList.remove('active'));
            filter.classList.add('active');
            
            // Mostrar/ocultar dias
            if (selectedDay === 'all') {
                programDays.forEach(day => day.classList.remove('hidden'));
            } else {
                programDays.forEach(day => {
                    if (day.dataset.day === selectedDay) {
                        day.classList.remove('hidden');
                    } else {
                        day.classList.add('hidden');
                    }
                });
            }
        });
    });
</script>
