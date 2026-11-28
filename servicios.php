<?php
/**
 * servicios.php — Actividades / Programa de NEXUS GAMING 2027
 * Muestra seis competencias generadas dinámicamente desde actividades.js
 */
include "header.php";
?>
    <main>
        <section class="portada actividades-hero">
            <div class="contenedor">
                <h1>Actividades</h1>
                <p>Consulta el programa completo de competencias de NEXUS GAMING 2027.</p>
            </div>
        </section>

        <section class="seccion programa">
            <div class="contenedor">
                <h2 class="titulo-seccion">Programa de competencias</h2>
                <p class="subtitulo-seccion">Seis torneos en distintas categorías y modalidades a lo largo del día.</p>
                <!-- Contenedor donde actividades.js insertará las seis cards dinámicamente -->
                <div class="cards" id="cards-programa"></div>
            </div>
        </section>
    </main>
<?php include "footer.php"; ?>