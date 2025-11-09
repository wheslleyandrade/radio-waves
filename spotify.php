<?php
/**
 * Spotify API Class - Gerencia integração com Spotify Web API
 */

header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');

class SpotifyAPI {
    private $clientId;
    private $clientSecret;
    private $tokenCacheFile;
    private $accessToken;
    private $tokenExpiry;
    
    public function __construct($clientId, $clientSecret, $tokenCacheFile = 'cache/spotify_token.json') {
        $this->clientId = $clientId;
        $this->clientSecret = $clientSecret;
        $this->tokenCacheFile = $tokenCacheFile;
        
        $cacheDir = dirname($tokenCacheFile);
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0755, true);
        }
        
        $this->loadCachedToken();
    }
    
    /**
     * Carrega token do cache se ainda válido
     */
    private function loadCachedToken() {
        if (file_exists($this->tokenCacheFile)) {
            $data = json_decode(file_get_contents($this->tokenCacheFile), true);
            
            if ($data && isset($data['access_token']) && isset($data['expires_at'])) {
                if (time() < $data['expires_at']) {
                    $this->accessToken = $data['access_token'];
                    $this->tokenExpiry = $data['expires_at'];
                    return true;
                }
            }
        }
        
        return false;
    }
    
    /**
     * Salva token no cache
     */
    private function saveCachedToken($token, $expiresIn) {
        $data = [
            'access_token' => $token,
            'expires_at' => time() + $expiresIn - 60 // 60 segundos de margem
        ];
        
        file_put_contents($this->tokenCacheFile, json_encode($data));
    }
    
    /**
     * Autentica na API do Spotify usando Client Credentials
     */
    public function authenticate() {
        if ($this->accessToken && time() < $this->tokenExpiry) {
            return true;
        }
        
        try {
            $ch = curl_init();
            
            curl_setopt_array($ch, [
                CURLOPT_URL => 'https://accounts.spotify.com/api/token',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query(['grant_type' => 'client_credentials']),
                CURLOPT_HTTPHEADER => [
                    'Authorization: Basic ' . base64_encode($this->clientId . ':' . $this->clientSecret),
                    'Content-Type: application/x-www-form-urlencoded'
                ],
                CURLOPT_TIMEOUT => 10
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200 && $response) {
                $data = json_decode($response, true);
                
                if (isset($data['access_token'])) {
                    $this->accessToken = $data['access_token'];
                    $this->tokenExpiry = time() + $data['expires_in'];
                    
                    $this->saveCachedToken($data['access_token'], $data['expires_in']);
                    
                    return true;
                }
            }
            
            error_log('Spotify authentication failed: HTTP ' . $httpCode);
            return false;
            
        } catch (Exception $e) {
            error_log('Spotify authentication error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Busca uma track no Spotify
     */
    public function searchTrack($artist, $title) {
        if (!$this->authenticate()) {
            return null;
        }
        
        try {
            $query = trim($artist) . ' ' . trim($title);
            $query = urlencode($query);
            
            $ch = curl_init();
            
            curl_setopt_array($ch, [
                CURLOPT_URL => "https://api.spotify.com/v1/search?q={$query}&type=track&limit=1",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $this->accessToken
                ],
                CURLOPT_TIMEOUT => 10
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200 && $response) {
                $data = json_decode($response, true);
                
                if (isset($data['tracks']['items'][0])) {
                    $track = $data['tracks']['items'][0];
                    return $this->parseTrackData($track);
                }
            }
            
            return null;
            
        } catch (Exception $e) {
            error_log('Spotify searchTrack error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Busca detalhes completos de uma track pelo ID
     */
    public function getTrackDetails($trackId) {
        if (!$this->authenticate()) {
            return null;
        }
        
        try {
            $ch = curl_init();
            
            curl_setopt_array($ch, [
                CURLOPT_URL => "https://api.spotify.com/v1/tracks/{$trackId}",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $this->accessToken
                ],
                CURLOPT_TIMEOUT => 10
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200 && $response) {
                $track = json_decode($response, true);
                return $this->parseTrackData($track);
            }
            
            return null;
            
        } catch (Exception $e) {
            error_log('Spotify getTrackDetails error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Busca características de áudio de uma track
     */
    public function getAudioFeatures($trackId) {
        if (!$this->authenticate()) {
            return null;
        }
        
        try {
            $ch = curl_init();
            
            curl_setopt_array($ch, [
                CURLOPT_URL => "https://api.spotify.com/v1/audio-features/{$trackId}",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER => [
                    'Authorization: Bearer ' . $this->accessToken
                ],
                CURLOPT_TIMEOUT => 10
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200 && $response) {
                return json_decode($response, true);
            }
            
            return null;
            
        } catch (Exception $e) {
            error_log('Spotify getAudioFeatures error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Parse dados da track do Spotify para formato padronizado
     */
    private function parseTrackData($track) {
        if (!$track) {
            return null;
        }
        
        $artists = [];
        if (isset($track['artists'])) {
            foreach ($track['artists'] as $artist) {
                $artists[] = $artist['name'];
            }
        }
        
        $coverUrl = null;
        if (isset($track['album']['images']) && count($track['album']['images']) > 0) {
            $coverUrl = $track['album']['images'][0]['url'];
        }
        
        $genres = [];
        if (isset($track['album']['genres'])) {
            $genres = $track['album']['genres'];
        }
        
        return [
            'spotify_id' => $track['id'] ?? null,
            'artist' => implode(', ', $artists),
            'title' => $track['name'] ?? '',
            'album' => $track['album']['name'] ?? null,
            'cover_url' => $coverUrl,
            'duration' => isset($track['duration_ms']) ? (int)($track['duration_ms'] / 1000) : null,
            'year' => isset($track['album']['release_date']) ? (int)substr($track['album']['release_date'], 0, 4) : null,
            'genre' => !empty($genres) ? implode(', ', $genres) : null,
            'spotify_url' => $track['external_urls']['spotify'] ?? null,
            'popularity' => $track['popularity'] ?? null,
            'preview_url' => $track['preview_url'] ?? null
        ];
    }
    
    /**
     * Formata duração em segundos para MM:SS
     */
    public static function formatDuration($seconds) {
        if (!$seconds) {
            return '0:00';
        }
        
        $minutes = floor($seconds / 60);
        $seconds = $seconds % 60;
        
        return sprintf('%d:%02d', $minutes, $seconds);
    }
    
    /**
     * Formata tempo relativo (ex: "Há 5 min")
     */
    public static function formatTimeAgo($minutes) {
        if ($minutes < 1) {
            return 'Agora';
        } elseif ($minutes < 60) {
            return "Há {$minutes} min";
        } elseif ($minutes < 1440) {
            $hours = floor($minutes / 60);
            return "Há {$hours}h";
        } else {
            $days = floor($minutes / 1440);
            return "Há {$days}d";
        }
    }
}
