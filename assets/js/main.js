/**
 * Radio Waves - Script Principal
 * Gerencia interações e funcionalidades da aplicação
 */

const RadioApp = {
    /**
     * Estado da aplicação
     */
    state: {
        isMobileMenuOpen: false
    },

    /**
     * Elementos do DOM
     */
    elements: {},

    /**
     * Inicializa a aplicação
     */
    init() {
        // Aguarda o DOM estar pronto
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => {
                this.cacheElements();
                this.bindEvents();
                this.initScrollAnimations();
                this.setActiveMenuItem();
                console.log('Radio Waves - Aplicação inicializada');
            });
        } else {
            this.cacheElements();
            this.bindEvents();
            this.initScrollAnimations();
            this.setActiveMenuItem();
            console.log('Radio Waves - Aplicação inicializada');
        }
    },

    /**
     * Define o item de menu ativo com base na página atual
     */
    setActiveMenuItem() {
        const currentPage = window.location.pathname.split('/').pop() || 'index.php';
        
        // Remover active de todos os links
        document.querySelectorAll('.nav-link, .mobile-menu-link').forEach(link => {
            link.classList.remove('active');
        });
        
        // Mapear páginas para os data-page
        const pageMap = {
            'index.php': 'inicio',
            '': 'inicio',
            'sobre-nos.php': 'sobre',
            'programacao.php': 'programacao',
            'contato.php': 'contato'
        };
        
        const dataPage = pageMap[currentPage];
        
        if (dataPage) {
            // Adicionar active aos links correspondentes
            document.querySelectorAll(`[data-page="${dataPage}"]`).forEach(link => {
                link.classList.add('active');
                
                // Para links de navegação desktop, adicionar classe text-white
                if (link.classList.contains('nav-link')) {
                    link.classList.remove('text-white/80');
                    link.classList.add('text-white');
                }
            });
        }
    },

    /**
     * Armazena referências dos elementos do DOM
     */
    cacheElements() {
        // Menu Mobile
        this.elements.mobileMenuButton = document.getElementById('mobile-menu-button');
        this.elements.mobileMenu = document.getElementById('mobile-menu');
        this.elements.menuIcon = document.getElementById('menu-icon');
        this.elements.closeIcon = document.getElementById('close-icon');
        this.elements.mobileMenuLinks = document.querySelectorAll('.mobile-menu-link');
    },

    /**
     * Vincula eventos aos elementos
     */
    bindEvents() {
        // Menu Mobile
        if (this.elements.mobileMenuButton) {
            this.elements.mobileMenuButton.addEventListener('click', () => this.toggleMobileMenu());
        }

        // Links do menu mobile
        if (this.elements.mobileMenuLinks) {
            this.elements.mobileMenuLinks.forEach(link => {
                link.addEventListener('click', () => this.closeMobileMenu());
            });
        }
    },

    /**
     * Toggle do menu mobile
     */
    toggleMobileMenu() {
        this.state.isMobileMenuOpen = !this.state.isMobileMenuOpen;
        
        if (this.state.isMobileMenuOpen) {
            this.openMobileMenu();
        } else {
            this.closeMobileMenu();
        }
    },

    /**
     * Abre o menu mobile
     */
    openMobileMenu() {
        this.elements.mobileMenu.classList.add('active');
        this.elements.menuIcon.classList.add('hidden');
        this.elements.closeIcon.classList.remove('hidden');
        this.state.isMobileMenuOpen = true;
    },

    /**
     * Fecha o menu mobile
     */
    closeMobileMenu() {
        this.elements.mobileMenu.classList.remove('active');
        this.elements.menuIcon.classList.remove('hidden');
        this.elements.closeIcon.classList.add('hidden');
        this.state.isMobileMenuOpen = false;
    },

    /**
     * Inicializa as animações de scroll
     */
    initScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observar todos os elementos com animação de scroll
        document.querySelectorAll('.fade-in-scroll').forEach(el => {
            observer.observe(el);
        });
    }
};

// Inicializa a aplicação
RadioApp.init();

// Expõe a API globalmente para uso externo
window.RadioApp = RadioApp;

// Inicializar player se estiver na página inicial
if (window.RADIO_CONFIG && typeof RadioPlayer !== 'undefined') {
    document.addEventListener('DOMContentLoaded', () => {
        window.radioPlayer = new RadioPlayer(window.RADIO_CONFIG);
    });
}
