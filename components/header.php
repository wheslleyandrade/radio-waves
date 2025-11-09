<nav class="fixed top-0 left-0 right-0 bg-black/30 backdrop-blur-lg border-b border-white/10 z-50">
    <div class="container-fluid">
        <div class="flex items-center justify-between h-20">
            
            <div class="flex items-center gap-3 animate-fade-in-up flex-shrink-0">
                <div class="w-11 h-11 sm:w-12 sm:h-12 bg-white rounded-xl flex items-center justify-center shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 sm:w-7 sm:h-7 text-gray-900">
                        <path d="M8.25 4.5a3.75 3.75 0 117.5 0v8.25a3.75 3.75 0 11-7.5 0V4.5z" />
                        <path d="M6 10.5a.75.75 0 01.75.75v1.5a5.25 5.25 0 1010.5 0v-1.5a.75.75 0 011.5 0v1.5a6.751 6.751 0 01-6 6.709v2.291h3a.75.75 0 010 1.5h-7.5a.75.75 0 010-1.5h3v-2.291a6.751 6.751 0 01-6-6.709v-1.5A.75.75 0 016 10.5z" />
                    </svg>
                </div>
                <div class="hidden sm:block">
                    <h2 class="text-white text-xl font-bold tracking-tight">Radio Waves</h2>
                    <p class="text-white/70 text-xs font-medium">Sua música, sua vibe</p>
                </div>
            </div>
            
            <div class="hidden lg:flex items-center gap-2 animate-fade-in-up animate-delay-100">
                <a href="index.php" class="nav-link text-white/80" data-page="inicio">Início</a>
                <a href="sobre-nos.php" class="nav-link text-white/80" data-page="sobre">Sobre Nós</a>
                <a href="programacao.php" class="nav-link text-white/80" data-page="programacao">Programação</a>
                <a href="contato.php" class="nav-link text-white/80" data-page="contato">Contato</a>
            </div>
            
            <div class="flex items-center gap-2 animate-fade-in-up animate-delay-200 flex-shrink-0">
                <button class="icon-button group" aria-label="Buscar">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-white/70 group-hover:text-white transition-colors">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </button>
                
                <button class="lg:hidden icon-button" aria-label="Menu" id="mobile-menu-button">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-white" id="menu-icon">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6 text-white hidden" id="close-icon">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
        </div>
    </div>
</nav>

<!-- Menu Mobile -->
<div class="mobile-menu lg:hidden" id="mobile-menu">
    <div class="container-fluid py-4">
        <a href="index.php" class="mobile-menu-link" data-page="inicio">Início</a>
        <a href="sobre-nos.php" class="mobile-menu-link" data-page="sobre">Sobre Nós</a>
        <a href="programacao.php" class="mobile-menu-link" data-page="programacao">Programação</a>
        <a href="contato.php" class="mobile-menu-link" data-page="contato">Contato</a>
    </div>
</div>
