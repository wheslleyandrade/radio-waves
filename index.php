<?php
$config = require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radio Waves - Sua música, sua vibe | Ouça ao vivo</title>
    <meta name="description" content="Radio Waves - A melhor rádio online. Músicas, programas ao vivo e podcasts 24h. Ouça agora!">
    <meta name="keywords" content="rádio online, música ao vivo, streaming rádio, podcasts, programação musical, ouvir rádio online">
    <meta name="author" content="Radio Waves">
    <meta name="robots" content="index, follow">
    <meta name="page:language" content="pt-BR" />
    <meta name="page:type" content="player" />
    <link rel="canonical" href="https://radiowaves.example.com">
    <meta name="theme-color" content="#1e3a8a">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Radio Waves">
    <meta name="format-detection" content="telephone=no">
    <meta property="og:title" content="Radio Waves - Sua música, sua vibe">
    <meta property="og:description" content="Radio Waves - A melhor rádio online. Músicas, programas ao vivo e podcasts 24h. Ouça agora!">
    <meta property="og:image" content="https://radiowaves.example.com/assets/img/logo.png">
    <meta property="og:url" content="https://radiowaves.example.com">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="Radio Waves">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Radio Waves - Sua música, sua vibe">
    <meta name="twitter:description" content="Radio Waves - A melhor rádio online. Músicas, programas ao vivo e podcasts 24h. Ouça agora!">
    <meta name="twitter:image" content="https://radiowaves.example.com/assets/img/logo.png">
    <meta name="twitter:site" content="@radiowaves">
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/logo.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/logo.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/img/logo.png">
    <link rel="sitemap" type="application/xml" href="https://radiowaves.example.com/sitemap.xml">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "RadioStation",
            "name": "Radio Waves",
            "description": "Sua música, sua vibe",
            "url": "https://radiowaves.example.com",
            "logo": "https://radiowaves.example.com/assets/img/logo.png",
            "sameAs": [
                "https://instagram.com/radiowaves",
                "https://twitter.com/radiowaves",
                "https://facebook.com/radiowaves"
            ]
        }
    </script>
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BroadcastService",
            "name": "Radio Waves",
            "broadcastDisplayName": "Radio Waves",
            "inLanguage": "pt-BR",
            "isLiveBroadcast": true,
            "publisher": {
                "@type": "Organization",
                "name": "Radio Waves",
                "logo": "https://radiowaves.example.com/assets/img/logo.png",
                "url": "https://radiowaves.example.com"
            },
            "potentialAction": {
                "@type": "ListenAction",
                "target": {
                    "@type": "EntryPoint",
                    "urlTemplate": "https://radiowaves.example.com",
                    "actionPlatform": [
                        "http://schema.org/DesktopWebPlatform",
                        "http://schema.org/MobileWebPlatform"
                    ]
                }
            }
        }
    </script>
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "Radio Waves",
            "url": "https://radiowaves.example.com",
            "description": "Radio Waves - A melhor rádio online. Músicas, programas ao vivo e podcasts 24h. Ouça agora!",
            "inLanguage": "pt-BR"
        }
    </script>
    <script>
        window.RADIO_CONFIG = {
            "stream_url": "<?php echo $config['stream']['url']; ?>",
            "radio_name": "<?php echo $config['radio']['name']; ?>",
            "radio_slogan": "<?php echo $config['radio']['slogan']; ?>",
            "page_title": "<?php echo $config['radio']['page_title']; ?>",
            "logo_url": "<?php echo $config['radio']['logo_url']; ?>"
        };
    </script>
</head>
<body>
    
    <!-- Header Component -->
    <?php include 'components/header.php'; ?>
    
    <!-- Hero Component -->
    <?php include 'components/hero.php'; ?>
    
    <!-- Banner Component -->
    <?php include 'components/banner.php'; ?>
    
    <!-- Recent Tracks Component -->
    <?php include 'components/recent-tracks.php'; ?>
    
    <!-- Footer Component -->
    <?php include 'components/footer.php'; ?>
    
    <!-- Scripts -->
    <script src="assets/js/color-thief.min.js"></script>
    <script src="assets/js/player.js"></script>
    <script src="assets/js/recent-tracks.js"></script>
    <script src="assets/js/main.js"></script>
    
</body>
</html>
