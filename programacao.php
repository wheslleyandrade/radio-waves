<?php
$config = require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programação - Radio Waves | Grade de Programas</title>
    <meta name="description" content="Confira a programação completa da Radio Waves. Veja os horários dos seus programas favoritos e conheça nossos DJs.">
    <meta name="keywords" content="programação radio waves, grade de programas, horários, djs">
    <link rel="canonical" href="https://radiowaves.example.com/programacao">
    <meta name="theme-color" content="#1e3a8a">
    <meta property="og:title" content="Programação - Radio Waves">
    <meta property="og:description" content="Confira a programação completa da Radio Waves. Veja os horários dos seus programas favoritos.">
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
    
    <!-- Schedule Content Component -->
    <?php include 'components/schedule-content.php'; ?>
    
    <!-- Footer Component -->
    <?php include 'components/footer.php'; ?>
    
    <!-- Scripts -->
    <script src="assets/js/main.js"></script>
    
</body>
</html>
