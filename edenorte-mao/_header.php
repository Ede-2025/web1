<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) : "Edenorte - Sector Mao"; ?></title>
    <meta name="description" content="Portal del Sector Mao de Edenorte para gestiones y noticias.">
    <link rel="icon" href="assets/img/logo.png" type="image/png">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;700;800&display=swap" rel="stylesheet">
</head>
<body>

    <header class="header">
        <div class="container header__container">
            <a href="index.php" class="header__logo">
                <img src="assets/img/logo.png" alt="edenorte" height="34">
            </a>
            <button class="nav-toggle" aria-label="Abrir menú">
                <span class="nav-toggle__line"></span>
                <span class="nav-toggle__line"></span>
                <span class="nav-toggle__line"></span>
            </button>
            <nav class="nav">
                <ul class="nav__list">
                    <li class="nav__item"><a href="index.php" class="nav__link">Inicio</a></li>
                    <li class="nav__item"><a href="gestion_comercial.php" class="nav__link">Gestión Comercial</a></li>
                    <li class="nav__item"><a href="gestion_cobranza.php" class="nav__link">Gestión Cobranza</a></li>
                    <li class="nav__item"><a href="lectura_facturacion.php" class="nav__link">Lectura y Distribución</a></li>
                    <li class="nav__item"><a href="centro_tecnico.php" class="nav__link">Centro Técnico</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
