<?php

include "header.php";
?>
    <main>
        <!-- Quiénes somos e historia -->
        <section class="seccion nosotros-intro">
            <div class="contenedor">
                <h2 class="titulo-seccion">Nosotros</h2>
                <p class="subtitulo-seccion">NEXUS GAMING nace como una iniciativa para reunir a la comunidad gamer costarricense en un espacio de competencia, entretenimiento y convivencia, promoviendo el talento, el trabajo en equipo y el respeto entre jugadores.</p>
            </div>
        </section>

        <!-- Objetivo y misión -->
        <section class="seccion objetivos">
            <div class="contenedor">
                <div class="cards">
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/nosotros/organizacion.webp" alt="Objetivo del evento NEXUS GAMING" loading="lazy">
                            <span class="placeholder-imagen oculto">Objetivo del evento</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>Objetivo</h3>
                            <p>Crear un festival competitivo donde los jugadores de Costa Rica puedan demostrar sus habilidades, competir en sus videojuegos favoritos y formar parte de una comunidad creciente.</p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/carrusel/banner-torneos.webp" alt="Misión NEXUS GAMING 2027" loading="lazy">
                            <span class="placeholder-imagen oculto">Misión</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>Misión</h3>
                            <p>Promover el talento local, el trabajo en equipo y el respeto entre jugadores a través de torneos organizados, reglas claras y un ambiente seguro para todos los participantes.</p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/nosotros/comunidad.webp" alt="Comunidad gamer NEXUS GAMING" loading="lazy">
                            <span class="placeholder-imagen oculto">Comunidad gamer</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>Comunidad</h3>
                            <p>Un punto de encuentro para la comunidad gamer costarricense, donde se fomenta la convivencia, el aprendizaje y el compañerismo más allá de la competencia.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Organizadores -->
        <section class="seccion organizadores">
            <div class="contenedor">
                <h2 class="titulo-seccion">Organizadores</h2>
                <div class="cards">
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/nosotros/organizacion.webp" alt="Comité Organizador NEXUS GAMING" loading="lazy">
                            <span class="placeholder-imagen oculto">Organización</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>Comité Organizador NEXUS GAMING</h3>
                            <p>Equipo universitario responsable de la planificación, logística y ejecución del festival NEXUS GAMING 2027.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Patrocinadores y aliados (cards con flex-wrap obligatorio) -->
        <section class="seccion patrocinadores">
            <div class="contenedor">
                <h2 class="titulo-seccion">Patrocinadores y aliados</h2>
                <p class="subtitulo-seccion">Organizaciones que apoyan NEXUS GAMING 2027.</p>
                <div class="cards patrocinadores-grid">
                    <!-- Card 1: NEXUS ESPORTS -->
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/patrocinadores/nexus-esports.png" alt="Logotipo NEXUS ESPORTS" loading="lazy">
                            <span class="placeholder-imagen oculto">NEXUS ESPORTS</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>NEXUS ESPORTS</h3>
                            <p>Organizador del evento. Encargado de la coordinación general y las competencias.</p>
                        </div>
                    </div>
                    <!-- Card 2: TECH ZONE -->
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/patrocinadores/tech-zone.png" alt="Logotipo TECH ZONE" loading="lazy">
                            <span class="placeholder-imagen oculto">TECH ZONE</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>TECH ZONE</h3>
                            <p>Aliado tecnológico. Proveedor de equipos y conectividad para los torneos.</p>
                        </div>
                    </div>
                    <!-- Card 3: PIXEL LAB -->
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/patrocinadores/pixel-lab.png" alt="Logotipo PIXEL LAB" loading="lazy">
                            <span class="placeholder-imagen oculto">PIXEL LAB</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>PIXEL LAB</h3>
                            <p>Patrocinador principal. Apoyo en premios y producción del evento.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
<?php include "footer.php"; ?>