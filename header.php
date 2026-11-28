
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NEXUS GAMING 2027 — Festival de Videojuegos y Esports</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Orbitron:wght@400;500;700&family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/estilos.css?v=3">
</head>
<body>
    <header class="header">
        <div class="contenedor">
            <div class="logo">
                <span class="logo-imagen-wrapper">
                    <img src="./img/logo/nexus-logo.png" alt="Logotipo NEXUS GAMING" loading="lazy">
                    <span class="logo-icono oculto">N</span>
                </span>
            </div>

            <button class="hamburguesa" id="btnMenu" aria-label="Abrir menú" aria-expanded="false" aria-controls="menuPrincipal">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav class="menu" id="menuPrincipal">
                <ul>
                    <li><a href="index.php" class="<?= ($paginaActual === 'index.php') ? 'activo' : '' ?>">Inicio</a></li>
                    <li><a href="nosotros.php" class="<?= ($paginaActual === 'nosotros.php') ? 'activo' : '' ?>">Nosotros</a></li>
                    <li><a href="servicios.php" class="<?= ($paginaActual === 'servicios.php') ? 'activo' : '' ?>">Actividades</a></li>
                    <li><a href="contacto.php" class="<?= ($paginaActual === 'contacto.php') ? 'activo' : '' ?>">Inscripción</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- ($paginaActual === 'index.php') ? 'activo' : '', permite resaltar el enlace + css .menu a.activo-->