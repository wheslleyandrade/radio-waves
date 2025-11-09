<?php
/**
 * Player API - Endpoints para o player de rádio com integração Spotify
 */

ini_set('display_errors', '0');
error_reporting(E_ALL);

mb_internal_encoding('UTF-8');
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/spotify.php';

class PlayerAPI {
    private $config;
    private $db;
    private $spotify;
    
    public function __construct($config) {
        $this->config = $config;
        $this->db = new Database($config['database']['path']);
        $this->spotify = new SpotifyAPI(
            $config['spotify']['client_id'],
            $config['spotify']['client_secret'],
            $config['spotify']['token_cache_file']
        );
    }
    
    /**
     * Processa requisições da API
     */
    public function handleRequest() {
        try {
            $endpoint = $_GET['endpoint'] ?? '';
            
            switch ($endpoint) {
                case 'now-playing':
                    $this->getNowPlaying();
                    break;
                    
                case 'recent-tracks':
                    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 6;
                    $this->getRecentTracks($limit);
                    break;
                    
                case 'track-details':
                    $id = $_GET['id'] ?? '';
                    $this->getTrackDetails($id);
                    break;
                    
                case 'stats':
                    $this->getStats();
                    break;
                    
                default:
                    $this->sendError('Invalid endpoint', 400);
            }
            
        } catch (Exception $e) {
            $this->sendError($e->getMessage(), 500);
        }
    }
    
    /**
     * Retorna informações da música tocando agora com dados do Spotify
     */
    private function getNowPlaying() {
        try {
            $metadata = $this->getStreamMetadata();
            
            if (!$metadata || empty($metadata['artist']) || empty($metadata['title'])) {
                $this->sendResponse([
                    'success' => true,
                    'data' => [
                        'artist' => '',
                        'title' => $this->config['radio']['slogan'],
                        'album' => '',
                        'cover_url' => '',
                        'duration' => null,
                        'year' => null,
                        'genre' => '',
                        'spotify_url' => '',
                        'dominant_color' => null,
                        'stream_online' => true,
                        'timestamp' => time()
                    ]
                ]);
                return;
            }
            
            $artist = $metadata['artist'];
            $title = $metadata['title'];
            
            $track = $this->db->getTrack($artist, $title);
            
            if (!$track) {
                $spotifyData = $this->spotify->searchTrack($artist, $title);
                
                if ($spotifyData) {
                    $trackId = $this->db->saveTrack($spotifyData);
                    
                    if ($trackId) {
                        $this->db->logPlayHistory($trackId);
                        $track = $this->db->getTrack($artist, $title);
                    }
                }
            } else {
                $this->db->updatePlayCount($track['id']);
                $this->db->logPlayHistory($track['id']);
            }
            
            $response = [
                'success' => true,
                'data' => [
                    'artist' => $artist,
                    'title' => $title,
                    'album' => $track['album'] ?? '',
                    'cover_url' => $track['cover_url'] ?? '',
                    'duration' => $track['duration'] ?? null,
                    'duration_formatted' => $track['duration'] ? SpotifyAPI::formatDuration($track['duration']) : null,
                    'year' => $track['year'] ?? null,
                    'genre' => $track['genre'] ?? '',
                    'spotify_url' => $track['spotify_url'] ?? '',
                    'spotify_id' => $track['spotify_id'] ?? '',
                    'dominant_color' => $track['dominant_color'] ?? null,
                    'stream_online' => true,
                    'timestamp' => time()
                ]
            ];
            
            $this->sendResponse($response);
            
        } catch (Exception $e) {
            error_log('getNowPlaying error: ' . $e->getMessage());
            $this->sendError('Failed to get now playing', 500);
        }
    }
    
    /**
     * Retorna as últimas músicas tocadas
     */
    private function getRecentTracks($limit = 6) {
        try {
            $tracks = $this->db->getRecentTracks($limit);
            
            $formattedTracks = array_map(function($track) {
                return [
                    'id' => $track['id'],
                    'spotify_id' => $track['spotify_id'],
                    'artist' => $track['artist'],
                    'title' => $track['title'],
                    'album' => $track['album'],
                    'cover_url' => $track['cover_url'],
                    'duration' => $track['duration'],
                    'duration_formatted' => SpotifyAPI::formatDuration($track['duration']),
                    'year' => $track['year'],
                    'genre' => $track['genre'],
                    'spotify_url' => $track['spotify_url'],
                    'dominant_color' => $track['dominant_color'],
                    'play_count' => $track['play_count'],
                    'last_played' => $track['last_played'],
                    'minutes_ago' => $track['minutes_ago'],
                    'time_ago_formatted' => SpotifyAPI::formatTimeAgo($track['minutes_ago'])
                ];
            }, $tracks);
            
            $this->sendResponse([
                'success' => true,
                'data' => $formattedTracks,
                'count' => count($formattedTracks)
            ]);
            
        } catch (Exception $e) {
            error_log('getRecentTracks error: ' . $e->getMessage());
            $this->sendError('Failed to get recent tracks', 500);
        }
    }
    
    /**
     * Retorna detalhes de uma track específica
     */
    private function getTrackDetails($id) {
        try {
            if (empty($id)) {
                $this->sendError('Track ID is required', 400);
                return;
            }
            
            $track = $this->db->getTrackBySpotifyId($id);
            
            if (!$track) {
                $spotifyData = $this->spotify->getTrackDetails($id);
                
                if ($spotifyData) {
                    $trackId = $this->db->saveTrack($spotifyData);
                    $track = $this->db->getTrackBySpotifyId($id);
                }
            }
            
            if (!$track) {
                $this->sendError('Track not found', 404);
                return;
            }
            
            $this->sendResponse([
                'success' => true,
                'data' => [
                    'id' => $track['id'],
                    'spotify_id' => $track['spotify_id'],
                    'artist' => $track['artist'],
                    'title' => $track['title'],
                    'album' => $track['album'],
                    'cover_url' => $track['cover_url'],
                    'duration' => $track['duration'],
                    'duration_formatted' => SpotifyAPI::formatDuration($track['duration']),
                    'year' => $track['year'],
                    'genre' => $track['genre'],
                    'spotify_url' => $track['spotify_url'],
                    'dominant_color' => $track['dominant_color'],
                    'play_count' => $track['play_count'],
                    'last_played' => $track['last_played']
                ]
            ]);
            
        } catch (Exception $e) {
            error_log('getTrackDetails error: ' . $e->getMessage());
            $this->sendError('Failed to get track details', 500);
        }
    }
    
    /**
     * Retorna estatísticas gerais
     */
    private function getStats() {
        try {
            $stats = $this->db->getStats();
            
            $this->sendResponse([
                'success' => true,
                'data' => $stats
            ]);
            
        } catch (Exception $e) {
            error_log('getStats error: ' . $e->getMessage());
            $this->sendError('Failed to get stats', 500);
        }
    }
    
    /**
     * Busca metadados do stream atual
     */
    private function getStreamMetadata() {
        $streamUrl = $this->config['stream']['url'];
        
        if (empty($streamUrl)) {
            return null;
        }
        
        try {
            $context = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'header' => "Icy-MetaData: 1\r\nUser-Agent: RadioPlayer/1.0\r\n",
                    'timeout' => 10,
                    'follow_location' => 1,
                    'max_redirects' => 3,
                    'ignore_errors' => true
                ]
            ]);
            
            $stream = @fopen($streamUrl, 'r', false, $context);
            if (!$stream) {
                return null;
            }
            
            $meta_data = stream_get_meta_data($stream);
            $icy_metaint = -1;
            
            if (isset($meta_data['wrapper_data'])) {
                foreach ($meta_data['wrapper_data'] as $header) {
                    if (stripos($header, 'icy-metaint') === 0) {
                        $tmp = explode(":", $header, 2);
                        $icy_metaint = intval(trim($tmp[1] ?? '0'));
                        break;
                    }
                }
            }
            
            if ($icy_metaint > 0) {
                $audioData = @stream_get_contents($stream, $icy_metaint);
                if ($audioData === false) {
                    fclose($stream);
                    return null;
                }
                
                $metaLengthByte = @stream_get_contents($stream, 1);
                if ($metaLengthByte === false || strlen($metaLengthByte) !== 1) {
                    fclose($stream);
                    return null;
                }
                
                $metaLength = ord($metaLengthByte) * 16;
                
                if ($metaLength > 0) {
                    $metadataBlock = @stream_get_contents($stream, $metaLength);
                    fclose($stream);
                    
                    if ($metadataBlock !== false && strpos($metadataBlock, 'StreamTitle=') !== false) {
                        $title = $this->parseStreamTitle($metadataBlock);
                        
                        if ($title) {
                            return $this->parseArtistTitle($title);
                        }
                    }
                } else {
                    fclose($stream);
                }
            } else {
                fclose($stream);
            }
            
            return null;
            
        } catch (Exception $e) {
            error_log('getStreamMetadata error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Parse StreamTitle do metadata
     */
    private function parseStreamTitle($metadataBlock) {
        if (
            preg_match("/StreamTitle='([^']*)'/", $metadataBlock, $matches) ||
            preg_match('/StreamTitle="([^"]*)"/', $metadataBlock, $matches)
        ) {
            $title = trim($matches[1]);
            
            if (!mb_check_encoding($title, 'UTF-8')) {
                $title = mb_convert_encoding($title, 'UTF-8', 'ISO-8859-1');
            }
            
            return !empty($title) ? $title : null;
        }
        
        return null;
    }
    
    /**
     * Parse artista e título do metadata
     */
    private function parseArtistTitle($metadata) {
        $artist = '';
        $title = '';
        
        if (strpos($metadata, ' - ') !== false) {
            $parts = explode(' - ', $metadata, 2);
            $artist = trim($parts[0]);
            $title = trim($parts[1]);
        } elseif (stripos($metadata, ' by ') !== false) {
            $parts = preg_split('/ by /i', $metadata, 2);
            $title = trim($parts[0]);
            $artist = trim($parts[1] ?? '');
        } else {
            $title = $metadata;
        }
        
        return [
            'artist' => $artist,
            'title' => $title,
            'full_title' => $metadata
        ];
    }
    
    /**
     * Envia resposta JSON
     */
    private function sendResponse($data) {
        header('Cache-Control: no-cache, must-revalidate');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
    
    /**
     * Envia erro JSON
     */
    private function sendError($message, $code = 400) {
        http_response_code($code);
        echo json_encode([
            'success' => false,
            'error' => $message,
            'code' => $code
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}

try {
    $config = require_once __DIR__ . '/config.php';
    $api = new PlayerAPI($config);
    $api->handleRequest();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Internal server error',
        'code' => 500
    ], JSON_UNESCAPED_UNICODE);
}
