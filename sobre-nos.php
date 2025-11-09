<?php
$config = require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nós - Radio Waves | Nossa História</title>
    <meta name="description" content="Conheça a história da Radio Waves e nossa equipe apaixonada por música. Transmitindo as melhores músicas há anos.">
    <meta name="keywords" content="sobre radio waves, história, equipe, rádio online">
    <link rel="canonical" href="https://radiowaves.example.com/sobre-nos">
    <meta name="theme-color" content="#1e3a8a">
    <meta property="og:title" content="Sobre Nós - Radio Waves">
    <meta property="og:description" content="Conheça a história da Radio Waves e nossa equipe apaixonada por música.">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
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
    
    <!-- About Content Component -->
    <?php include 'components/about-content.php'; ?>
    
    <!-- Footer Component -->
    <?php include 'components/footer.php'; ?>
    
    <!-- Scripts -->
    <script src="assets/js/main.js"></script>
    
</body>
</html>
