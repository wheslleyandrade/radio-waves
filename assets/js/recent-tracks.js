/**
 * Recent Tracks - Gerencia exibição de músicas tocadas recentemente
 */

class RecentTracks {
    constructor() {
        this.container = document.querySelector('[data-element="recent-tracks-grid"]');
        this.updateInterval = null;
        
        if (this.container) {
            this.init();
        }
    }
    
    init() {
        this.loadTracks();
        
        this.updateInterval = setInterval(() => {
            this.loadTracks();
        }, 30000);
    }
    
    async loadTracks() {
        try {
            const response = await fetch('player-api.php?endpoint=recent-tracks&limit=6');
            const data = await response.json();
            
            if (data.success && data.data) {
                this.renderTracks(data.data);
            }
        } catch (error) {
            console.error('Failed to load recent tracks:', error);
        }
    }
    
    renderTracks(tracks) {
        if (!this.container || !tracks.length) return;
        
        this.container.innerHTML = tracks.map((track, index) => `
            <article class="track-card fade-in-scroll visible" data-track="${index + 1}">
                <div class="flex gap-4 p-4">
                    <div class="track-cover" style="${track.cover_url ? `background-image: url(${track.cover_url}); background-size: cover; background-position: center;` : ''}">
                        ${track.spotify_url ? `
                        <a href="${track.spotify_url}" target="_blank" rel="noopener noreferrer" class="play-button-overlay" aria-label="Abrir no Spotify">
                            <div class="play-button-small">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-gray-900">
                                    <path d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm4.586 14.424c-.18.295-.563.387-.857.207-2.348-1.435-5.304-1.76-8.785-.964-.335.077-.67-.133-.746-.469-.077-.335.132-.67.469-.746 3.809-.87 7.077-.496 9.713 1.115.293.18.386.563.206.857zm1.22-2.716c-.226.367-.706.482-1.072.257-2.687-1.652-6.785-2.131-9.965-1.166-.413.127-.848-.106-.975-.517-.127-.413.106-.848.517-.975 3.632-1.102 8.147-.568 11.238 1.329.366.226.481.707.257 1.072zm.105-2.835C14.692 8.95 9.375 8.775 6.297 9.71c-.493.15-1.016-.13-1.166-.624-.15-.493.13-1.016.624-1.166 3.532-1.073 9.404-.865 13.115 1.338.445.264.59.838.327 1.282-.264.443-.838.59-1.282.326z"/>
                                </svg>
                            </div>
                        </a>
                        ` : ''}
                    </div>
                    
                    <div class="flex-1 min-w-0 flex flex-col justify-center">
                        <h3 class="text-lg font-bold text-gray-900 mb-1.5 line-clamp-2 group-hover:text-gray-700 transition-colors" data-info="title">${this.escapeHtml(track.title)}</h3>
                        <p class="text-sm text-gray-600 mb-3 line-clamp-1" data-info="artist">${this.escapeHtml(track.artist)}</p>
                        
                        <div class="flex items-center gap-3 text-xs text-gray-500">
                            ${track.duration_formatted ? `
                            <span class="flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-13a.75.75 0 00-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 000-1.5h-3.25V5z" clip-rule="evenodd" />
                                </svg>
                                <span data-info="duration">${track.duration_formatted}</span>
                            </span>
                            ` : ''}
                            <span class="flex items-center gap-1.5">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                </svg>
                                <span data-info="time">${track.time_ago_formatted}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </article>
        `).join('');
    }
    
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    destroy() {
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
            this.updateInterval = null;
        }
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.recentTracks = new RecentTracks();
    });
} else {
    window.recentTracks = new RecentTracks();
}

window.RecentTracks = RecentTracks;
