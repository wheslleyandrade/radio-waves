<?php

/**
 * API da RÃƒÂ¡dio Web
 * @version 1.0.0
 */

ini_set('display_errors', '0');
error_reporting(E_ALL);

mb_internal_encoding('UTF-8');
header('Content-Type: application/json; charset=utf-8');

register_shutdown_function(function () {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(500);
        }
        echo json_encode([
            'success' => false,
            'error' => 'Internal server error',
            'code' => 500
        ], JSON_UNESCAPED_UNICODE);
    }
});

try {
    $config = require_once __DIR__ . '/config.php';
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Configuration error',
        'code' => 500
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function getClientIP()
{
    $ipKeys = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'REMOTE_ADDR'];
    foreach ($ipKeys as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = trim(explode(',', $_SERVER[$key])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '127.0.0.1';
}

class SimpleCache
{
    private static $cacheDir = 'cache/';
    private static $prefix = 'radio_';

    private static function ensureCacheDir()
    {
        if (!is_dir(self::$cacheDir)) {
            if (!@mkdir(self::$cacheDir, 0755, true)) {
                error_log('CACHE ERROR: Failed to create cache directory: ' . self::$cacheDir);
                return false;
            }
        }

        if (!is_writable(self::$cacheDir)) {
            error_log('CACHE ERROR: Cache directory is not writable: ' . self::$cacheDir);
            return false;
        }

        return true;
    }

    private static function getCacheFile($key)
    {
        return self::$cacheDir . md5(self::$prefix . $key) . '.cache';
    }

    public static function get($key)
    {
        $file = self::getCacheFile($key);
        if (!file_exists($file)) return null;

        $data = @json_decode(file_get_contents($file), true);
        if ($data === null || !isset($data['expires']) || $data['expires'] < time()) {
            @unlink($file);
            return null;
        }
        return $data['value'];
    }

    public static function set($key, $value, $ttl)
    {
        if (!self::ensureCacheDir()) {
            error_log('CACHE ERROR: Cannot set cache for key: ' . $key);
            return false;
        }

        $file = self::getCacheFile($key);
        $data = ['value' => $value, 'expires' => time() + $ttl];

        $result = @file_put_contents($file, json_encode($data, JSON_UNESCAPED_UNICODE), LOCK_EX);

        if ($result === false) {
            error_log('CACHE ERROR: Failed to write cache file: ' . $file);
            return false;
        }

        return true;
    }

    public static function delete($key)
    {
        $file = self::getCacheFile($key);
        return file_exists($file) ? @unlink($file) : false;
    }

    public static function clear()
    {
        if (!is_dir(self::$cacheDir)) return;

        $files = glob(self::$cacheDir . '*.cache');
        if (is_array($files)) {
            foreach ($files as $file) {
                @unlink($file);
            }
        }
    }
}

class RateLimiter
{
    public static function isAllowed($ip, $maxRequests, $timeWindow)
    {
        $key = "rate_limit_" . md5($ip);
        $requests = SimpleCache::get($key) ?: [];
        $now = time();

        $requests = array_filter($requests, function ($time) use ($now, $timeWindow) {
            return ($now - $time) < $timeWindow;
        });

        if (count($requests) >= $maxRequests) {
            return false;
        }

        $requests[] = $now;
        SimpleCache::set($key, $requests, $timeWindow);

        return true;
    }
}

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Cache-Control: no-cache, must-revalidate, max-age=0');

class RadioAPI
{
    private $config;
    private $clientIP;
    private $debugMode;
    private $currentTime;

    public function __construct($config)
    {
        $this->config = $config;
        $this->clientIP = getClientIP();
        $this->debugMode = $config['api']['debug_mode'];
        $this->currentTime = time();
    }

    public function handleRequest()
    {
        try {
            if (!RateLimiter::isAllowed(
                $this->clientIP,
                $this->config['api']['rate_limit_requests'],
                $this->config['api']['rate_limit_window']
            )) {
                $this->sendError('Rate limit exceeded', 429);
                return;
            }

            $endpoint = $_GET['endpoint'] ?? '';
            $forceRefresh = isset($_GET['refresh']) && $_GET['refresh'] === 'true';

            switch ($endpoint) {
                case 'now-playing':
                    $this->sendResponse(
                        $this->getNowPlaying($forceRefresh),
                        'now_playing'
                    );
                    break;

                case 'stream-status':
                    $this->sendResponse(
                        $this->getStreamStatus($forceRefresh),
                        'stream_status'
                    );
                    break;

                case 'health-check':
                    $this->sendResponse(
                        $this->getHealthCheck($forceRefresh),
                        'health_check'
                    );
                    break;

                default:
                    $this->sendError('Invalid endpoint', 400);
            }
        } catch (Exception $e) {
            $message = $this->debugMode ? $e->getMessage() : 'Internal server error';
            $this->sendError($message, 500);
        }
    }

    private function getFromCache($cacheKey, $forceRefresh, $ttl, $generator)
    {
        if (!$forceRefresh) {
            $cached = SimpleCache::get($cacheKey);
            if ($cached !== null) {
                return $cached;
            }
        }

        $data = $generator();
        SimpleCache::set($cacheKey, $data, $ttl);
        return $data;
    }

    private function getNowPlaying($forceRefresh = false)
    {
        return $this->getFromCache(
            'now_playing',
            $forceRefresh,
            $this->config['cache']['now_playing']['internal'],
            function () {
                $streamStatus = $this->checkStreamOnline();
                $metadata = null;

                if ($streamStatus && $this->config['stream']['metadata_enabled']) {
                    $metadata = $this->getStreamMetadata(false);
                }

                $artist = '';
                $title = '';
                $fullTitle = $metadata ?: $this->config['radio']['slogan'];

                if ($metadata) {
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
                }

                return [
                    'success' => true,
                    'data' => [
                        'artist' => $artist,
                        'title' => $title ?: $this->config['radio']['slogan'],
                        'full_title' => $fullTitle,
                        'show' => $this->config['radio']['slogan'],
                        'stream_online' => $streamStatus,
                        'timestamp' => $this->currentTime,
                        'cache_time' => $this->config['cache']['now_playing']['browser']
                    ]
                ];
            }
        );
    }

    private function getStreamStatus($forceRefresh = false)
    {
        return $this->getFromCache(
            'stream_status',
            $forceRefresh,
            $this->config['cache']['stream_status']['internal'],
            function () {
                $isOnline = $this->checkStreamOnline();
                $streamInfo = $this->detectStreamInfo();

                return [
                    'success' => true,
                    'data' => [
                        'online' => $isOnline,
                        'bitrate' => $streamInfo['bitrate'],
                        'format' => $streamInfo['format'],
                        'stream_url' => $this->config['stream']['url'],
                        'last_check' => $this->currentTime,
                        'cache_time' => $this->config['cache']['stream_status']['browser']
                    ]
                ];
            }
        );
    }

    private function getHealthCheck($forceRefresh = false)
    {
        return $this->getFromCache(
            'health_check',
            $forceRefresh,
            $this->config['cache']['health_check']['internal'],
            function () use ($forceRefresh) {
                $streamStatus = $this->getStreamStatus($forceRefresh);
                $cacheWritable = is_dir('cache/') && is_writable('cache/');

                return [
                    'success' => true,
                    'data' => [
                        'stream_online' => $streamStatus['data']['online'],
                        'api_status' => 'ok',
                        'cache_status' => $cacheWritable ? 'ok' : 'error',
                        'timestamp' => $this->currentTime,
                        'version' => '1.0.0',
                        'cache_time' => $this->config['cache']['health_check']['browser']
                    ]
                ];
            }
        );
    }

    private function checkStreamOnline()
    {
        $streamUrl = $this->config['stream']['url'];
        if (empty($streamUrl)) return false;

        $context = stream_context_create([
            'http' => [
                'timeout' => $this->config['stream']['check_timeout'],
                'method' => 'HEAD',
                'header' => "User-Agent: RadioAPI/2.2\r\n"
            ]
        ]);

        $headers = @get_headers($streamUrl, 0, $context);
        if ($headers === false) return false;

        $statusLine = $headers[0] ?? '';
        return (strpos($statusLine, '200') !== false || strpos($statusLine, '302') !== false);
    }

    private function detectStreamInfo()
    {
        $defaultInfo = [
            'bitrate' => 'N/A',
            'format' => 'Unknown'
        ];

        $streamUrl = $this->config['stream']['url'];
        if (empty($streamUrl)) return $defaultInfo;

        $headers = $this->getStreamHeaders($streamUrl);
        if (!$headers) return $defaultInfo;

        $info = $defaultInfo;

        foreach ($headers as $header) {
            $header = strtolower($header);

            if (strpos($header, 'icy-br') === 0) {
                $parts = explode(':', $header, 2);
                if (isset($parts[1])) {
                    $bitrate = intval(trim($parts[1]));
                    if ($bitrate > 0) {
                        $info['bitrate'] = $bitrate . 'kbps';
                    }
                }
            }

            if (strpos($header, 'content-type') === 0) {
                if (strpos($header, 'audio/mpeg') !== false || strpos($header, 'audio/mp3') !== false) {
                    $info['format'] = 'MP3';
                } elseif (strpos($header, 'audio/aac') !== false || strpos($header, 'audio/aacp') !== false) {
                    $info['format'] = 'AAC';
                } elseif (strpos($header, 'audio/ogg') !== false) {
                    $info['format'] = 'OGG';
                }
            }
        }

        return $info;
    }

    private function getStreamHeaders($streamUrl)
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "Icy-MetaData: 1\r\nUser-Agent: RadioAPI/2.2\r\n",
                'timeout' => $this->config['stream']['metadata_timeout'],
                'follow_location' => 1,
                'max_redirects' => 3,
                'ignore_errors' => true
            ]
        ]);

        $stream = @fopen($streamUrl, 'r', false, $context);
        if (!$stream) return null;

        $metaData = stream_get_meta_data($stream);
        fclose($stream);

        return isset($metaData['wrapper_data']) ? $metaData['wrapper_data'] : null;
    }

    private function getStreamMetadata($forceRefresh = false)
    {
        return $this->getFromCache(
            'stream_meta',
            $forceRefresh,
            $this->config['cache']['metadata']['internal'],
            function () {
                $metadata = $this->fetchStreamMetadata($this->config['stream']['url']);
                return $metadata ?: $this->config['radio']['slogan'];
            }
        );
    }

    private function fetchStreamMetadata($streamUrl)
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "Icy-MetaData: 1\r\nUser-Agent: RadioAPI/2.2\r\n",
                'timeout' => $this->config['stream']['metadata_timeout'],
                'follow_location' => 1,
                'max_redirects' => 3,
                'ignore_errors' => true
            ]
        ]);

        $stream = @fopen($streamUrl, 'r', false, $context);
        if (!$stream) return false;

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
                return false;
            }

            $metaLengthByte = @stream_get_contents($stream, 1);
            if ($metaLengthByte === false || strlen($metaLengthByte) !== 1) {
                fclose($stream);
                return false;
            }

            $metaLength = ord($metaLengthByte) * 16;

            if ($metaLength > 0) {
                $metadataBlock = @stream_get_contents($stream, $metaLength);
                fclose($stream);

                if ($metadataBlock !== false && strpos($metadataBlock, 'StreamTitle=') !== false) {
                    return $this->parseStreamTitle($metadataBlock);
                }
            } else {
                fclose($stream);
            }
        } else {
            fclose($stream);
        }

        return false;
    }

    private function parseStreamTitle($metadataBlock)
    {
        if (
            preg_match("/StreamTitle='([^']*)'/", $metadataBlock, $matches) ||
            preg_match('/StreamTitle="([^"]*)"/', $metadataBlock, $matches)
        ) {

            $title = trim($matches[1]);

            if (!mb_check_encoding($title, 'UTF-8')) {
                $title = mb_convert_encoding($title, 'UTF-8', 'ISO-8859-1');
            }

            return !empty($title) ? $title : false;
        }

        return false;
    }

    private function sendResponse($data, $cacheType = 'default')
    {
        $etag = md5(json_encode($data, JSON_UNESCAPED_UNICODE));
        header("ETag: \"$etag\"");

        $clientEtag = $_SERVER['HTTP_IF_NONE_MATCH'] ?? '';
        if ($clientEtag === "\"$etag\"") {
            http_response_code(304);
            exit;
        }

        $cacheTime = $this->config['cache'][$cacheType]['browser'] ?? 5;

        header("Cache-Control: public, max-age=$cacheTime");
        header("Last-Modified: " . gmdate('D, d M Y H:i:s', $this->currentTime) . ' GMT');

        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    private function sendError($message, $code = 400)
    {
        header('Cache-Control: no-cache, no-store, must-revalidate');
        http_response_code($code);

        echo json_encode([
            'success' => false,
            'error' => $message,
            'code' => $code,
            'timestamp' => $this->currentTime
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}

$api = new RadioAPI($config);
$api->handleRequest();
