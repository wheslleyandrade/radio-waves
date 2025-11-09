<?php
/**
 * Configuração da Aplicação Radio Waves
 * Carrega variáveis do arquivo .env
 */

header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');

function loadEnv($path = __DIR__ . '/.env') {
    if (!file_exists($path)) {
        throw new Exception('.env file not found');
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $env = [];

    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            $value = trim($value, '"\'');

            $env[$key] = $value;
        }
    }

    return $env;
}

$envVars = loadEnv();

$config = [
    'radio' => [
        'name' => $envVars['RADIO_NAME'] ?? 'Radio Waves',
        'slogan' => $envVars['RADIO_SLOGAN'] ?? 'Sua música, sua vibe',
        'frequency' => $envVars['RADIO_FREQUENCY'] ?? '',
        'type' => $envVars['RADIO_TYPE'] ?? 'online',
        'page_title' => $envVars['META_TITLE'] ?? 'Radio Waves',
        'logo_url' => 'assets/img/logo.png'
    ],
    
    'stream' => [
        'url' => $envVars['STREAM_URL'] ?? '',
        'format' => $envVars['STREAM_FORMAT'] ?? 'mp3',
        'bitrate' => $envVars['STREAM_BITRATE'] ?? '128',
        'metadata_enabled' => true,
        'check_timeout' => 5,
        'metadata_timeout' => 10
    ],
    
    'spotify' => [
        'client_id' => $envVars['SPOTIFY_CLIENT_ID'] ?? '',
        'client_secret' => $envVars['SPOTIFY_CLIENT_SECRET'] ?? '',
        'token_cache_file' => 'cache/spotify_token.json'
    ],
    
    'contact' => [
        'email' => $envVars['CONTACT_EMAIL'] ?? '',
        'phone' => $envVars['CONTACT_PHONE'] ?? '',
        'whatsapp' => $envVars['CONTACT_WHATSAPP'] ?? '',
        'address' => $envVars['CONTACT_ADDRESS'] ?? ''
    ],
    
    'social' => [
        'facebook' => $envVars['SOCIAL_FACEBOOK'] ?? '',
        'instagram' => $envVars['SOCIAL_INSTAGRAM'] ?? '',
        'twitter' => $envVars['SOCIAL_TWITTER'] ?? '',
        'youtube' => $envVars['SOCIAL_YOUTUBE'] ?? ''
    ],
    
    'seo' => [
        'title' => $envVars['META_TITLE'] ?? '',
        'description' => $envVars['META_DESCRIPTION'] ?? '',
        'keywords' => $envVars['META_KEYWORDS'] ?? ''
    ],
    
    'style' => [
        'hero_gradient_primary' => $envVars['HERO_GRADIENT_PRIMARY'] ?? '30, 58, 138',
        'hero_gradient_secondary' => $envVars['HERO_GRADIENT_SECONDARY'] ?? '30, 64, 175'
    ],
    
    'database' => [
        'path' => __DIR__ . '/' . ($envVars['DB_PATH'] ?? 'database/radio.db')
    ],
    
    'cache' => [
        'metadata_ttl' => (int)($envVars['CACHE_METADATA_TTL'] ?? 86400),
        'spotify_ttl' => (int)($envVars['CACHE_SPOTIFY_TTL'] ?? 604800),
        'now_playing' => [
            'internal' => 10,
            'browser' => 5
        ],
        'stream_status' => [
            'internal' => 30,
            'browser' => 15
        ],
        'health_check' => [
            'internal' => 60,
            'browser' => 30
        ],
        'metadata' => [
            'internal' => 15
        ]
    ],
    
    'api' => [
        'debug_mode' => false,
        'rate_limit_requests' => 100,
        'rate_limit_window' => 60
    ]
];

return $config;
