<?php include "header.php"; ?>
    <main>
        <!-- Sección 1: Carrusel principal -->
        <section class="portada">
            <div class="contenedor">
                <div class="carrusel-principal">
                    <div class="carrusel-track" id="carruselTrack">
                        <!-- Diapositiva 1 -->
                        <div class="carrusel-slide">
                            <div class="carrusel-imagen">
                                <img src="./img/carrusel/banner-evento.webp" alt="Banner del evento NEXUS GAMING 2027" loading="lazy"> <!-- retrasa recarga de imagenes -->
                                <span class="placeholder-imagen oculto">NEXUS GAMING 2027</span>
                            </div>
                            <div class="carrusel-contenido">
                                <h2>NEXUS GAMING 2027</h2>
                                <p>El festival competitivo de videojuegos y esports más esperado de Costa Rica.</p>
                                <a href="contacto.php" class="btn">Inscríbete ahora</a>
                            </div>
                        </div>
                        <!-- Diapositiva 2 -->
                        <div class="carrusel-slide">
                            <div class="carrusel-imagen">
                                <img src="./img/carrusel/banner-torneos.webp" alt="Banner de torneos de videojuegos NEXUS GAMING 2027" loading="lazy">
                                <span class="placeholder-imagen oculto">Seis videojuegos en competencia</span>
                            </div>
                            <div class="carrusel-contenido">
                                <h2>Compite en seis videojuegos</h2>
                                <p>Mario Kart, FC 26, Tekken 8, Rocket League, Fortnite y Valorant.</p>
                                <a href="servicios.php" class="btn">Ver programa</a>
                            </div>
                        </div>
                        <!-- Diapositiva 3 -->
                        <div class="carrusel-slide">
                            <div class="carrusel-imagen">
                                <img src="./img/carrusel/banner-comunidad.webp" alt="Banner de la comunidad gamer NEXUS GAMING 2027" loading="lazy">
                                <span class="placeholder-imagen oculto">Comunidad gamer costarricense</span>
                            </div>
                            <div class="carrusel-contenido">
                                <h2>Demuestra tus habilidades</h2>
                                <p>Únete a 200 participantes y compite por el reconocimiento de la comunidad.</p>
                                <a href="contacto.php" class="btn">Inscríbete ahora</a>
                            </div>
                        </div>
                    </div>
                    <!-- Flechas de navegación -->
                    <button class="carrusel-btn prev" id="btnCarruselPrev" aria-label="Diapositiva anterior">&#10094;</button> 
                    <button class="carrusel-btn next" id="btnCarruselNext" aria-label="Diapositiva siguiente">&#10095;</button>
                    <!-- Indicadores de posición, puntos -->
                    <div class="carrusel-indicadores" id="carruselIndicadores">
                        <button class="indicador activo" data-indice="0" type="button" aria-label="Diapositiva 1"></button>
                        <button class="indicador" data-indice="1" type="button" aria-label="Diapositiva 2"></button>
                        <button class="indicador" data-indice="2" type="button" aria-label="Diapositiva 3"></button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección 2: Información del evento -->
        <section class="seccion info-evento">
            <div class="contenedor">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-icono">📅</div>
                        <h3>Fecha</h3>
                        <p>Sábado 20 de marzo de 2027</p>
                    </div>
                    <div class="info-item">
                        <div class="info-icono">🕐</div>
                        <h3>Horario</h3>
                        <p>9:00 a. m. a 8:00 p. m.</p>
                    </div>
                    <div class="info-item">
                        <div class="info-icono">📍</div>
                        <h3>Lugar</h3>
                        <p>Centro de Convenciones de Costa Rica</p>
                    </div>
                    <div class="info-item">
                        <div class="info-icono">🎫</div>
                        <h3>Inscripción</h3>
                        <p>Gratuita — Cupo para 200 participantes</p>
                    </div>
                </div>

                <!-- ELEMENTO NUEVO : Cuenta regresiva -->
                <div class="cuenta-regresiva">
                    <h3 class="titulo-cuenta">Tiempo restante para NEXUS GAMING 2027</h3>
                    <div class="reloj-cuenta">
                        <div class="unidad-tiempo">
                            <span class="valor" id="dias">00</span>
                            <span class="etiqueta">Días</span>
                        </div>
                        <div class="unidad-tiempo">
                            <span class="valor" id="horas">00</span>
                            <span class="etiqueta">Horas</span>
                        </div>
                        <div class="unidad-tiempo">
                            <span class="valor" id="minutos">00</span>
                            <span class="etiqueta">Minutos</span>
                        </div>
                        <div class="unidad-tiempo">
                            <span class="valor" id="segundos">00</span>
                            <span class="etiqueta">Segundos</span>
                        </div>
                    </div>
                </div>
                <!-- FIN ELEMENTO NUEVO -->
            </div>
        </section>

        <!-- Sección 3: La experiencia NEXUS -->
        <section class="seccion experiencia-nexus">
            <div class="contenedor">
                <h2 class="titulo-seccion">La experiencia NEXUS</h2>
                <p class="subtitulo-seccion">Competencia, entretenimiento y convivencia para la comunidad gamer.</p>
                <div class="cards">
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/carrusel/banner-torneos.webp" alt="Competencias NEXUS GAMING 2027" loading="lazy">
                            <span class="placeholder-imagen oculto">Competencias</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>Competencias</h3>
                            <p>Torneos organizados por categoría con reglas claras y arbitraje profesional.</p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/carrusel/banner-evento.webp" alt="Videojuegos NEXUS GAMING 2027" loading="lazy">
                            <span class="placeholder-imagen oculto">Videojuegos</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>Videojuegos</h3>
                            <p>Seis títulos competitivos en distintas categorías y modalidades de juego.</p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/nosotros/comunidad.webp" alt="Comunidad gamer NEXUS GAMING 2027" loading="lazy">
                            <span class="placeholder-imagen oculto">Comunidad gamer</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>Comunidad gamer</h3>
                            <p>Un espacio para conectar, aprender y compartir con otros jugadores de Costa Rica.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sección 4: Videojuegos destacados -->
        <section class="seccion videojuegos-destacados">
            <div class="contenedor">
                <h2 class="titulo-seccion">Videojuegos destacados</h2>
                <p class="subtitulo-seccion">Consulta el programa completo y los horarios de cada competencia.</p>
                <div class="cards">
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/videojuegos/mario-kart.webp" alt="Imagen del videojuego Mario Kart World" loading="lazy">
                            <span class="placeholder-imagen oculto">Mario Kart World</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>Mario Kart World</h3>
                            <p>Categoría: Carreras — Modalidad: Multijugador</p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/videojuegos/fc26.webp" alt="Imagen del videojuego EA Sports FC 26" loading="lazy">
                            <span class="placeholder-imagen oculto">EA Sports FC 26</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>EA Sports FC 26</h3>
                            <p>Categoría: Deportes — Modalidad: 1 vs. 1</p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/videojuegos/tekken8.webp" alt="Imagen del videojuego Tekken 8" loading="lazy">
                            <span class="placeholder-imagen oculto">Tekken 8</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>Tekken 8</h3>
                            <p>Categoría: Combate — Modalidad: 1 vs. 1</p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/videojuegos/rocket-league.webp" alt="Imagen del videojuego Rocket League" loading="lazy">
                            <span class="placeholder-imagen oculto">Rocket League</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>Rocket League</h3>
                            <p>Categoría: Deportes vehiculares — Modalidad: 2 vs. 2</p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/videojuegos/fortnite.webp" alt="Imagen del videojuego Fortnite" loading="lazy">
                            <span class="placeholder-imagen oculto">Fortnite</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>Fortnite</h3>
                            <p>Categoría: Battle Royale — Modalidad: Individual</p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="tarjeta-imagen">
                            <img src="./img/videojuegos/valorant.webp" alt="Imagen del videojuego Valorant" loading="lazy">
                            <span class="placeholder-imagen oculto">Valorant</span>
                        </div>
                        <div class="tarjeta-contenido">
                            <h3>Valorant</h3>
                            <p>Categoría: Shooter táctico — Modalidad: 5 vs. 5</p>
                        </div>
                    </div>
                </div>
                <div class="cta-programa">
                    <a href="servicios.php" class="btn">Consultar programa completo</a>
                </div>
            </div>
        </section>

        <!-- Sección 5: Llamada a la acción -->
        <section class="portada cta-final">
            <div class="contenedor">
                <h2>¿Estás listo para el desafío?</h2>
                <p>Inscríbete gratuitamente y asegura tu cupo en NEXUS GAMING 2027.</p>
                <a href="contacto.php" class="btn">Inscríbete ahora</a>
            </div>
        </section>
    </main>
    <script src="./js/cuenta-regresiva.js"></script>
<?php include "footer.php"; ?>