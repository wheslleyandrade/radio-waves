/**
 * Radio Player - Gerencia reprodução de áudio e integração com API
 */

class RadioPlayer {
    constructor(config) {
        this.config = config;
        this.audio = null;
        this.state = {
            isPlaying: false,
            isLoading: false,
            isError: false,
            currentTrack: null,
            retryCount: 0,
            maxRetries: 3,
            retryDelay: 2000
        };
        
        this.elements = {};
        this.updateInterval = null;
        this.colorThief = null;
        
        this.init();
    }
    
    /**
     * Inicializa o player
     */
    init() {
        this.cacheElements();
        this.bindEvents();
        this.initAudio();
        this.startMetadataUpdates();
        
        if (typeof ColorThief !== 'undefined') {
            this.colorThief = new ColorThief();
        }
        
        console.log('Radio Player initialized');
    }
    
    /**
     * Armazena referências dos elementos do DOM
     */
    cacheElements() {
        this.elements.playButton = document.querySelector('[data-action="play"]');
        this.elements.likeButton = document.querySelector('[data-action="like"]');
        this.elements.shareButton = document.querySelector('[data-action="share"]');
        this.elements.moreButton = document.querySelector('[data-action="more"]');
        
        this.elements.albumCover = document.querySelector('[data-element="album-cover"]');
        this.elements.artistName = document.querySelector('[data-element="artist-name"]');
        this.elements.songTitle = document.querySelector('[data-element="song-title"]');
        this.elements.metadata = document.querySelector('[data-element="metadata"]');
        this.elements.nextTrack = document.querySelector('[data-element="next-track"]');
        
        this.elements.yearInfo = document.querySelector('[data-info="year"]');
        this.elements.durationInfo = document.querySelector('[data-info="duration"]');
        this.elements.genreInfo = document.querySelector('[data-info="genre"]');
    }
    
    /**
     * Vincula eventos aos elementos
     */
    bindEvents() {
        if (this.elements.playButton) {
            this.elements.playButton.addEventListener('click', () => this.togglePlay());
        }
        
        if (this.elements.likeButton) {
            this.elements.likeButton.addEventListener('click', () => this.likeTrack());
        }
        
        if (this.elements.shareButton) {
            this.elements.shareButton.addEventListener('click', () => this.shareTrack());
        }
        
        if (this.elements.moreButton) {
            this.elements.moreButton.addEventListener('click', () => this.showMoreOptions());
        }
    }
    
    /**
     * Inicializa o elemento de áudio
     */
    initAudio() {
        this.audio = new Audio();
        this.audio.preload = 'none';
        
        this.audio.addEventListener('loadstart', () => this.onLoadStart());
        this.audio.addEventListener('canplay', () => this.onCanPlay());
        this.audio.addEventListener('playing', () => this.onPlaying());
        this.audio.addEventListener('pause', () => this.onPause());
        this.audio.addEventListener('error', (e) => this.onError(e));
        this.audio.addEventListener('ended', () => this.onEnded());
        this.audio.addEventListener('stalled', () => this.onStalled());
        this.audio.addEventListener('waiting', () => this.onWaiting());
    }
    
    /**
     * Toggle play/pause
     */
    togglePlay() {
        if (this.state.isPlaying) {
            this.pause();
        } else {
            this.play();
        }
    }
    
    /**
     * Inicia reprodução
     */
    async play() {
        try {
            if (!this.audio.src) {
                this.audio.src = this.config.stream_url;
            }
            
            this.setState({ isLoading: true, isError: false });
            this.updatePlayButton('loading');
            
            await this.audio.play();
            
        } catch (error) {
            console.error('Play error:', error);
            this.handlePlayError(error);
        }
    }
    
    /**
     * Pausa reprodução
     */
    pause() {
        this.audio.pause();
        this.setState({ isPlaying: false, isLoading: false });
        this.updatePlayButton('paused');
    }
    
    /**
     * Para reprodução e limpa
     */
    stop() {
        this.pause();
        this.audio.src = '';
        this.audio.load();
    }
    
    /**
     * Reconecta ao stream
     */
    async reconnect() {
        console.log('Attempting to reconnect...');
        
        this.stop();
        
        await this.sleep(this.state.retryDelay);
        
        await this.play();
    }
    
    /**
     * Tratamento de erro de reprodução
     */
    async handlePlayError(error) {
        this.setState({ isError: true, isLoading: false });
        this.updatePlayButton('error');
        
        if (this.state.retryCount < this.state.maxRetries) {
            this.state.retryCount++;
            console.log(`Retry ${this.state.retryCount}/${this.state.maxRetries}`);
            
            const delay = this.state.retryDelay * Math.pow(2, this.state.retryCount - 1);
            await this.sleep(delay);
            
            await this.reconnect();
        } else {
            console.error('Max retries reached');
            this.showError('Não foi possível conectar ao stream. Tente novamente mais tarde.');
        }
    }
    
    /**
     * Eventos do áudio
     */
    onLoadStart() {
        console.log('Audio loading...');
        this.setState({ isLoading: true });
        this.updatePlayButton('loading');
    }
    
    onCanPlay() {
        console.log('Audio can play');
        this.setState({ isLoading: false });
    }
    
    onPlaying() {
        console.log('Audio playing');
        this.setState({ isPlaying: true, isLoading: false, isError: false, retryCount: 0 });
        this.updatePlayButton('playing');
    }
    
    onPause() {
        console.log('Audio paused');
        this.setState({ isPlaying: false, isLoading: false });
        this.updatePlayButton('paused');
    }
    
    onError(e) {
        console.error('Audio error:', e);
        this.handlePlayError(e);
    }
    
    onEnded() {
        console.log('Audio ended, reconnecting...');
        this.reconnect();
    }
    
    onStalled() {
        console.log('Audio stalled');
        this.setState({ isLoading: true });
    }
    
    onWaiting() {
        console.log('Audio waiting');
        this.setState({ isLoading: true });
    }
    
    /**
     * Atualiza botão de play
     */
    updatePlayButton(state) {
        if (!this.elements.playButton) return;
        
        const svg = this.elements.playButton.querySelector('svg');
        if (!svg) return;
        
        const icons = {
            playing: '<path fill-rule="evenodd" d="M6.75 5.25a.75.75 0 01.75-.75H9a.75.75 0 01.75.75v13.5a.75.75 0 01-.75.75H7.5a.75.75 0 01-.75-.75V5.25zm7.5 0A.75.75 0 0115 4.5h1.5a.75.75 0 01.75.75v13.5a.75.75 0 01-.75.75H15a.75.75 0 01-.75-.75V5.25z" clip-rule="evenodd" />',
            paused: '<path fill-rule="evenodd" d="M4.5 5.653c0-1.426 1.529-2.33 2.779-1.643l11.54 6.348c1.295.712 1.295 2.573 0 3.285L7.28 19.991c-1.25.687-2.779-.217-2.779-1.643V5.653z" clip-rule="evenodd" />',
            loading: '<path fill-rule="evenodd" d="M4.5 5.653c0-1.426 1.529-2.33 2.779-1.643l11.54 6.348c1.295.712 1.295 2.573 0 3.285L7.28 19.991c-1.25.687-2.779-.217-2.779-1.643V5.653z" clip-rule="evenodd" />',
            error: '<path fill-rule="evenodd" d="M4.5 5.653c0-1.426 1.529-2.33 2.779-1.643l11.54 6.348c1.295.712 1.295 2.573 0 3.285L7.28 19.991c-1.25.687-2.779-.217-2.779-1.643V5.653z" clip-rule="evenodd" />'
        };
        
        svg.innerHTML = icons[state] || icons.paused;
        
        if (state === 'loading') {
            this.elements.playButton.classList.add('animate-pulse');
        } else {
            this.elements.playButton.classList.remove('animate-pulse');
        }
    }
    
    /**
     * Inicia atualizações periódicas de metadata
     */
    startMetadataUpdates() {
        this.updateMetadata();
        
        this.updateInterval = setInterval(() => {
            this.updateMetadata();
        }, 10000);
    }
    
    /**
     * Para atualizações de metadata
     */
    stopMetadataUpdates() {
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
            this.updateInterval = null;
        }
    }
    
    /**
     * Atualiza metadata da música atual
     */
    async updateMetadata() {
        try {
            const response = await fetch('player-api.php?endpoint=now-playing');
            const data = await response.json();
            
            if (data.success && data.data) {
                this.state.currentTrack = data.data;
                this.updateUI(data.data);
                
                if (data.data.cover_url) {
                    this.updateDominantColor(data.data.cover_url);
                }
            }
            
        } catch (error) {
            console.error('Failed to update metadata:', error);
        }
    }
    
    /**
     * Atualiza UI com dados da track
     */
    updateUI(track) {
        if (this.elements.albumCover && track.cover_url) {
            this.elements.albumCover.style.backgroundImage = `url(${track.cover_url})`;
            this.elements.albumCover.style.backgroundSize = 'cover';
            this.elements.albumCover.style.backgroundPosition = 'center';
        }
        
        if (this.elements.artistName) {
            this.elements.artistName.textContent = track.artist || 'Radio Waves';
        }
        
        if (this.elements.songTitle) {
            this.elements.songTitle.textContent = track.title || this.config.radio_slogan;
        }
        
        if (this.elements.yearInfo && track.year) {
            this.elements.yearInfo.textContent = track.year;
        }
        
        if (this.elements.durationInfo && track.duration_formatted) {
            this.elements.durationInfo.textContent = track.duration_formatted;
        }
        
        if (this.elements.genreInfo && track.genre) {
            this.elements.genreInfo.textContent = track.genre;
        }
        
        if (track.artist && track.title) {
            document.title = `${track.artist} - ${track.title} | ${this.config.radio_name}`;
        }
    }
    
    /**
     * Extrai e atualiza cor dominante do cover
     */
    async updateDominantColor(imageUrl) {
        if (!this.colorThief) return;
        
        try {
            const img = new Image();
            img.crossOrigin = 'Anonymous';
            
            img.onload = () => {
                try {
                    const color = this.colorThief.getColor(img);
                    
                    if (color) {
                        const root = document.documentElement;
                        root.style.setProperty('--hero-primary', color.join(', '));
                        
                        const complementary = this.getComplementaryColor(color);
                        root.style.setProperty('--hero-secondary', complementary.join(', '));
                    }
                } catch (error) {
                    console.error('Color extraction error:', error);
                }
            };
            
            img.src = imageUrl;
            
        } catch (error) {
            console.error('Failed to update dominant color:', error);
        }
    }
    
    /**
     * Calcula cor complementar
     */
    getComplementaryColor(rgb) {
        return rgb.map(c => Math.max(0, Math.floor(c * 0.7)));
    }
    
    /**
     * Curtir track atual
     */
    likeTrack() {
        if (!this.state.currentTrack) return;
        
        const likes = JSON.parse(localStorage.getItem('liked_tracks') || '[]');
        
        const trackId = this.state.currentTrack.spotify_id || 
                       `${this.state.currentTrack.artist}-${this.state.currentTrack.title}`;
        
        if (!likes.includes(trackId)) {
            likes.push(trackId);
            localStorage.setItem('liked_tracks', JSON.stringify(likes));
            
            if (this.elements.likeButton) {
                const svg = this.elements.likeButton.querySelector('svg');
                if (svg) {
                    svg.setAttribute('fill', 'currentColor');
                    svg.setAttribute('stroke', 'none');
                }
            }
            
            this.showNotification('Música adicionada aos favoritos!');
        } else {
            this.showNotification('Música já está nos favoritos!');
        }
    }
    
    /**
     * Compartilhar track atual
     */
    async shareTrack() {
        if (!this.state.currentTrack) return;
        
        const shareData = {
            title: `${this.state.currentTrack.artist} - ${this.state.currentTrack.title}`,
            text: `Ouvindo agora na ${this.config.radio_name}`,
            url: this.state.currentTrack.spotify_url || window.location.href
        };
        
        try {
            if (navigator.share) {
                await navigator.share(shareData);
            } else {
                await navigator.clipboard.writeText(shareData.url);
                this.showNotification('Link copiado para a área de transferência!');
            }
        } catch (error) {
            console.error('Share error:', error);
        }
    }
    
    /**
     * Mostrar mais opções
     */
    showMoreOptions() {
        console.log('Show more options');
    }
    
    /**
     * Mostra notificação
     */
    showNotification(message) {
        const notification = document.createElement('div');
        notification.className = 'fixed bottom-4 right-4 bg-gray-900 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in-up';
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.remove();
        }, 3000);
    }
    
    /**
     * Mostra erro
     */
    showError(message) {
        this.showNotification(message);
    }
    
    /**
     * Atualiza estado
     */
    setState(newState) {
        this.state = { ...this.state, ...newState };
    }
    
    /**
     * Sleep helper
     */
    sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }
    
    /**
     * Limpa recursos
     */
    destroy() {
        this.stopMetadataUpdates();
        
        if (this.audio) {
            this.audio.pause();
            this.audio.src = '';
            this.audio = null;
        }
    }
}

window.RadioPlayer = RadioPlayer;
