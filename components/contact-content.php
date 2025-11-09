<!-- Hero Section -->
<section class="relative hero-gradient overflow-hidden pt-20">
    <div class="absolute inset-0 bg-black/10"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 40px 40px;"></div>
    
    <div class="container-fluid relative z-10 py-16 sm:py-20 md:py-24 lg:py-28 text-center">
        <div class="max-w-4xl mx-auto animate-fade-in-up">
            <h1 class="text-white text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-black leading-tight tracking-tight drop-shadow-lg mb-6">
                Fale Conosco
            </h1>
            <p class="text-white/90 text-lg sm:text-xl md:text-2xl font-medium max-w-2xl mx-auto">
                Estamos aqui para ouvir você. Entre em contato conosco!
            </p>
        </div>
    </div>
</section>

<!-- Contact Form & Info -->
<section class="bg-gray-50 py-16 sm:py-20 md:py-24">
    <div class="container-fluid">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16">
                
                <!-- Formulário -->
                <div class="fade-in-scroll">
                    <div class="bg-white rounded-2xl shadow-xl p-8 lg:p-10">
                        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6">Envie sua Mensagem</h2>
                        <p class="text-gray-600 mb-8">
                            Preencha o formulário abaixo e entraremos em contato o mais breve possível.
                        </p>
                        
                        <form class="space-y-6" id="contact-form">
                            <!-- Nome -->
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-900 mb-2">
                                    Nome Completo *
                                </label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all outline-none"
                                    placeholder="Seu nome completo"
                                >
                            </div>
                            
                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-900 mb-2">
                                    E-mail *
                                </label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all outline-none"
                                    placeholder="seu@email.com"
                                >
                            </div>
                            
                            <!-- Telefone -->
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-gray-900 mb-2">
                                    Telefone
                                </label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all outline-none"
                                    placeholder="(00) 00000-0000"
                                >
                            </div>
                            
                            <!-- Assunto -->
                            <div>
                                <label for="subject" class="block text-sm font-semibold text-gray-900 mb-2">
                                    Assunto *
                                </label>
                                <select 
                                    id="subject" 
                                    name="subject" 
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all outline-none"
                                >
                                    <option value="">Selecione um assunto</option>
                                    <option value="sugestao">Sugestão Musical</option>
                                    <option value="parceria">Parceria / Publicidade</option>
                                    <option value="tecnico">Suporte Técnico</option>
                                    <option value="elogio">Elogio</option>
                                    <option value="reclamacao">Reclamação</option>
                                    <option value="outro">Outro</option>
                                </select>
                            </div>
                            
                            <!-- Mensagem -->
                            <div>
                                <label for="message" class="block text-sm font-semibold text-gray-900 mb-2">
                                    Mensagem *
                                </label>
                                <textarea 
                                    id="message" 
                                    name="message" 
                                    rows="5" 
                                    required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent transition-all outline-none resize-none"
                                    placeholder="Digite sua mensagem aqui..."
                                ></textarea>
                            </div>
                            
                            <!-- Botão Enviar -->
                            <button 
                                type="submit"
                                class="w-full bg-blue-900 text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-blue-800 transition-colors shadow-lg hover:shadow-xl"
                            >
                                Enviar Mensagem
                            </button>
                            
                            <p class="text-sm text-gray-500 text-center">
                                * Campos obrigatórios
                            </p>
                        </form>
                    </div>
                </div>
                
                <!-- Informações de Contato -->
                <div class="space-y-8 fade-in-scroll">
                    <!-- Informações Gerais -->
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6">Outras Formas de Contato</h2>
                        <p class="text-gray-600 mb-8">
                            Escolha a melhor forma de entrar em contato com a Radio Waves.
                        </p>
                    </div>
                    
                    <!-- Cards de Contato -->
                    <div class="space-y-6">
                        <!-- Telefone -->
                        <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-blue-600">
                                        <path fill-rule="evenodd" d="M1.5 4.5a3 3 0 013-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 01-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 006.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 011.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 01-3 3h-2.25C8.552 22.5 1.5 15.448 1.5 6.75V4.5z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-900 mb-1">Telefone</h3>
                                    <p class="text-gray-600 mb-2">Ligue para nossa central</p>
                                    <a href="tel:+5531999999999" class="text-blue-600 font-semibold hover:text-blue-700">
                                        (31) 99999-9999
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- WhatsApp -->
                        <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-green-600">
                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-900 mb-1">WhatsApp</h3>
                                    <p class="text-gray-600 mb-2">Converse conosco pelo app</p>
                                    <a href="https://wa.me/5531999999999" target="_blank" class="text-green-600 font-semibold hover:text-green-700">
                                        Iniciar Conversa
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Email -->
                        <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-purple-600">
                                        <path d="M1.5 8.67v8.58a3 3 0 003 3h15a3 3 0 003-3V8.67l-8.928 5.493a3 3 0 01-3.144 0L1.5 8.67z" />
                                        <path d="M22.5 6.908V6.75a3 3 0 00-3-3h-15a3 3 0 00-3 3v.158l9.714 5.978a1.5 1.5 0 001.572 0L22.5 6.908z" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-900 mb-1">E-mail</h3>
                                    <p class="text-gray-600 mb-2">Envie um e-mail para nós</p>
                                    <a href="mailto:contato@radiowaves.com" class="text-purple-600 font-semibold hover:text-purple-700">
                                        contato@radiowaves.com
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Endereço -->
                        <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                            <div class="flex items-start gap-4">
                                <div class="flex-shrink-0 w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-red-600">
                                        <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.682 2.282 16.975 16.975 0 001.145.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-900 mb-1">Endereço</h3>
                                    <p class="text-gray-600">
                                        Rua da Música, 123<br>
                                        Bairro Centro<br>
                                        Cidade - Estado<br>
                                        CEP 00000-000
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Redes Sociais -->
                    <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-2xl p-8 text-white">
                        <h3 class="text-xl font-bold mb-4">Siga-nos nas Redes Sociais</h3>
                        <p class="text-white/90 mb-6">
                            Fique por dentro de todas as novidades e interaja conosco!
                        </p>
                        <div class="flex flex-wrap gap-3">
                            <a href="#" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm px-4 py-2 rounded-lg font-semibold transition-colors">
                                Facebook
                            </a>
                            <a href="#" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm px-4 py-2 rounded-lg font-semibold transition-colors">
                                Instagram
                            </a>
                            <a href="#" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm px-4 py-2 rounded-lg font-semibold transition-colors">
                                Twitter
                            </a>
                            <a href="#" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm px-4 py-2 rounded-lg font-semibold transition-colors">
                                YouTube
                            </a>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="bg-white py-16 sm:py-20 md:py-24">
    <div class="container-fluid">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">Perguntas Frequentes</h2>
                <p class="text-gray-600 text-lg">
                    Encontre respostas rápidas para as dúvidas mais comuns
                </p>
            </div>
            
            <div class="space-y-4">
                <!-- FAQ 1 -->
                <div class="bg-gray-50 rounded-xl p-6 fade-in-scroll">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Como faço para ouvir a rádio?</h3>
                    <p class="text-gray-600">
                        Você pode ouvir a Radio Waves diretamente pelo nosso site, basta clicar no botão "Play" na página inicial. Também estamos disponíveis em aplicativos de streaming e plataformas de podcast.
                    </p>
                </div>
                
                <!-- FAQ 2 -->
                <div class="bg-gray-50 rounded-xl p-6 fade-in-scroll">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Posso fazer pedidos musicais?</h3>
                    <p class="text-gray-600">
                        Sim! Entre em contato conosco através do WhatsApp ou pelas redes sociais com sua sugestão musical. Adoramos receber pedidos dos nossos ouvintes!
                    </p>
                </div>
                
                <!-- FAQ 3 -->
                <div class="bg-gray-50 rounded-xl p-6 fade-in-scroll">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Como anunciar na Radio Waves?</h3>
                    <p class="text-gray-600">
                        Para informações sobre publicidade e parcerias, envie um e-mail para contato@radiowaves.com ou preencha o formulário acima selecionando "Parceria / Publicidade" no assunto.
                    </p>
                </div>
                
                <!-- FAQ 4 -->
                <div class="bg-gray-50 rounded-xl p-6 fade-in-scroll">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">A rádio funciona 24 horas?</h3>
                    <p class="text-gray-600">
                        Sim! A Radio Waves transmite 24 horas por dia, 7 dias por semana, sem interrupções. Sua música favorita está sempre disponível!
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Formulário de contato
    document.getElementById('contact-form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Aqui você implementaria o envio real do formulário
        // Por exemplo, usando fetch para enviar para um servidor
        
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        
        console.log('Formulário enviado:', data);
        
        // Simular envio
        alert('Mensagem enviada com sucesso! Entraremos em contato em breve.');
        this.reset();
    });
</script>
