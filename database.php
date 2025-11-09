<?php
/**
 * Database Class - Gerencia operações com SQLite
 */

header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');

class Database {
    private $db;
    private $dbPath;
    
    public function __construct($dbPath) {
        $this->dbPath = $dbPath;
        $this->connect();
        $this->createTables();
    }
    
    /**
     * Conecta ao banco de dados SQLite
     */
    private function connect() {
        try {
            $dir = dirname($this->dbPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            
            $this->db = new PDO('sqlite:' . $this->dbPath);
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $this->db->exec("PRAGMA encoding = 'UTF-8'");
            $this->db->exec("PRAGMA foreign_keys = ON");
            
        } catch (PDOException $e) {
            error_log('Database connection error: ' . $e->getMessage());
            throw new Exception('Failed to connect to database');
        }
    }
    
    /**
     * Cria as tabelas necessárias
     */
    private function createTables() {
        try {
            $this->db->exec("
                CREATE TABLE IF NOT EXISTS tracks (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    spotify_id TEXT UNIQUE,
                    artist TEXT NOT NULL,
                    title TEXT NOT NULL,
                    album TEXT,
                    cover_url TEXT,
                    duration INTEGER,
                    year INTEGER,
                    genre TEXT,
                    spotify_url TEXT,
                    dominant_color TEXT,
                    play_count INTEGER DEFAULT 1,
                    last_played DATETIME,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
            $this->db->exec("
                CREATE TABLE IF NOT EXISTS play_history (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    track_id INTEGER,
                    played_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (track_id) REFERENCES tracks(id)
                )
            ");
            
            $this->db->exec("CREATE INDEX IF NOT EXISTS idx_last_played ON tracks(last_played DESC)");
            $this->db->exec("CREATE INDEX IF NOT EXISTS idx_play_history_date ON play_history(played_at DESC)");
            $this->db->exec("CREATE INDEX IF NOT EXISTS idx_artist_title ON tracks(artist, title)");
            
        } catch (PDOException $e) {
            error_log('Database table creation error: ' . $e->getMessage());
            throw new Exception('Failed to create database tables');
        }
    }
    
    /**
     * Busca uma track pelo artista e título
     */
    public function getTrack($artist, $title) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM tracks 
                WHERE LOWER(artist) = LOWER(:artist) 
                AND LOWER(title) = LOWER(:title)
                LIMIT 1
            ");
            
            $stmt->execute([
                ':artist' => $artist,
                ':title' => $title
            ]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log('Database getTrack error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Busca uma track pelo Spotify ID
     */
    public function getTrackBySpotifyId($spotifyId) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM tracks 
                WHERE spotify_id = :spotify_id
                LIMIT 1
            ");
            
            $stmt->execute([':spotify_id' => $spotifyId]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log('Database getTrackBySpotifyId error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Salva uma nova track ou atualiza existente
     */
    public function saveTrack($data) {
        try {
            $existing = $this->getTrack($data['artist'], $data['title']);
            
            if ($existing) {
                $stmt = $this->db->prepare("
                    UPDATE tracks SET
                        spotify_id = :spotify_id,
                        album = :album,
                        cover_url = :cover_url,
                        duration = :duration,
                        year = :year,
                        genre = :genre,
                        spotify_url = :spotify_url,
                        dominant_color = :dominant_color,
                        play_count = play_count + 1,
                        last_played = CURRENT_TIMESTAMP
                    WHERE id = :id
                ");
                
                $stmt->execute([
                    ':id' => $existing['id'],
                    ':spotify_id' => $data['spotify_id'] ?? null,
                    ':album' => $data['album'] ?? null,
                    ':cover_url' => $data['cover_url'] ?? null,
                    ':duration' => $data['duration'] ?? null,
                    ':year' => $data['year'] ?? null,
                    ':genre' => $data['genre'] ?? null,
                    ':spotify_url' => $data['spotify_url'] ?? null,
                    ':dominant_color' => $data['dominant_color'] ?? null
                ]);
                
                return $existing['id'];
                
            } else {
                $stmt = $this->db->prepare("
                    INSERT INTO tracks (
                        spotify_id, artist, title, album, cover_url, 
                        duration, year, genre, spotify_url, dominant_color,
                        last_played
                    ) VALUES (
                        :spotify_id, :artist, :title, :album, :cover_url,
                        :duration, :year, :genre, :spotify_url, :dominant_color,
                        CURRENT_TIMESTAMP
                    )
                ");
                
                $stmt->execute([
                    ':spotify_id' => $data['spotify_id'] ?? null,
                    ':artist' => $data['artist'],
                    ':title' => $data['title'],
                    ':album' => $data['album'] ?? null,
                    ':cover_url' => $data['cover_url'] ?? null,
                    ':duration' => $data['duration'] ?? null,
                    ':year' => $data['year'] ?? null,
                    ':genre' => $data['genre'] ?? null,
                    ':spotify_url' => $data['spotify_url'] ?? null,
                    ':dominant_color' => $data['dominant_color'] ?? null
                ]);
                
                return $this->db->lastInsertId();
            }
            
        } catch (PDOException $e) {
            error_log('Database saveTrack error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Atualiza o contador de reprodução de uma track
     */
    public function updatePlayCount($trackId) {
        try {
            $stmt = $this->db->prepare("
                UPDATE tracks SET
                    play_count = play_count + 1,
                    last_played = CURRENT_TIMESTAMP
                WHERE id = :id
            ");
            
            return $stmt->execute([':id' => $trackId]);
            
        } catch (PDOException $e) {
            error_log('Database updatePlayCount error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Registra uma reprodução no histórico
     */
    public function logPlayHistory($trackId) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO play_history (track_id)
                VALUES (:track_id)
            ");
            
            return $stmt->execute([':track_id' => $trackId]);
            
        } catch (PDOException $e) {
            error_log('Database logPlayHistory error: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Busca as últimas tracks tocadas
     */
    public function getRecentTracks($limit = 6) {
        try {
            $stmt = $this->db->prepare("
                SELECT 
                    t.*,
                    CAST((julianday('now') - julianday(t.last_played)) * 24 * 60 AS INTEGER) as minutes_ago
                FROM tracks t
                WHERE t.last_played IS NOT NULL
                ORDER BY t.last_played DESC
                LIMIT :limit
            ");
            
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log('Database getRecentTracks error: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Busca estatísticas gerais
     */
    public function getStats() {
        try {
            $stmt = $this->db->query("
                SELECT 
                    COUNT(*) as total_tracks,
                    SUM(play_count) as total_plays,
                    (SELECT COUNT(*) FROM play_history) as history_count
                FROM tracks
            ");
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log('Database getStats error: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Limpa tracks antigas (mais de 30 dias sem tocar)
     */
    public function cleanOldTracks($days = 30) {
        try {
            $stmt = $this->db->prepare("
                DELETE FROM tracks
                WHERE last_played < datetime('now', '-' || :days || ' days')
                AND play_count < 5
            ");
            
            $stmt->execute([':days' => $days]);
            
            return $stmt->rowCount();
            
        } catch (PDOException $e) {
            error_log('Database cleanOldTracks error: ' . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Fecha a conexão com o banco
     */
    public function close() {
        $this->db = null;
    }
}
