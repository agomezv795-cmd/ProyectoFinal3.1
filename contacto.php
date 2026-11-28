<?php

include "header.php";
?>
    <main>
        <section class="portada contacto-hero">
            <div class="contenedor">
                <h1>Inscripción al Torneo</h1>
                <p>Regístrate gratuitamente en NEXUS GAMING 2027 y asegura tu cupo en la categoría de tu elección.</p>
            </div>
        </section>

        <section class="seccion formulario-seccion">
            <div class="contenedor">
                <form class="formulario-inscripcion" action="gracias.php" method="POST" novalidate>
                    <div id="mensajes-formulario"></div>

                    <label for="nombre">Nombre completo:</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Ej: Juan Pérez" required>

                    <label for="correo">Correo electrónico:</label>
                    <input type="email" id="correo" name="correo" placeholder="Ej: juan@email.com" required>

                    <label for="telefono">Teléfono (8 dígitos):</label>
                    <input type="tel" id="telefono" name="telefono" placeholder="Ej: 88881234" required maxlength="8">

                    <label for="edad">Edad (18 a 65 años):</label>
                    <input type="number" id="edad" name="edad" min="18" max="65" required>

                    <!-- Lista desplegable que permite seleccionar el videojuego en el que participará el usuario y enviar su valor a PHP -->
     
                    <label for="categoria">Categoría o actividad:</label> <!-- Etiqueta -->
                    <select id="categoria" name="categoria" required> <!-- Crea una lista-->
                        <option value="">Selecciona un videojuego</option> <!-- agrega un elemento a la lista, valor a php y texto visible a usuario-->
                        <option value="Mario Kart World">Mario Kart World — Carreras</option>
                        <option value="EA Sports FC 26">EA Sports FC 26 — Deportes</option>
                        <option value="Tekken 8">Tekken 8 — Combate</option>
                        <option value="Rocket League">Rocket League — Deportes vehiculares</option>
                        <option value="Fortnite">Fortnite — Battle Royale</option>
                        <option value="Valorant">Valorant — Shooter táctico</option>
                    </select>

                    <div class="check-group">
                        <input type="checkbox" id="terminos" name="terminos" required>
                        <label for="terminos">Acepto el <a href="#reglamento" class="enlace-reglamento">reglamento del torneo</a></label>
                    </div>

                    <button type="submit" class="btn">Enviar inscripción</button>
                </form>
            </div>
        </section>

        <!-- Preguntas frecuentes (accordion) -->
        <section class="seccion faq">
            <div class="contenedor">
                <h2 class="titulo-seccion">Preguntas frecuentes</h2>
                <div class="accordion">
                    <div class="item">
                        <button class="titulo" aria-expanded="false">¿Cuánto cuesta participar?</button>
                        <div class="contenido">
                            <p>La inscripción es completamente gratuita. No hay costo para participar en NEXUS GAMING 2027.</p>
                        </div>
                    </div>
                    <div class="item">
                        <button class="titulo" aria-expanded="false">¿Qué debo llevar?</button>
                        <div class="contenido">
                            <p>Lleva tu cédula de identidad o documento que acredite tu edad, y una copia impresa o digital de tu confirmación de inscripción.</p>
                        </div>
                    </div>
                    <div class="item">
                        <button class="titulo" aria-expanded="false">¿Cuál es la edad mínima?</button>
                        <div class="contenido">
                            <p>La edad mínima para participar es de 18 años y la máxima es de 65 años, según lo definido en el formulario de inscripción.</p>
                        </div>
                    </div>
                    <div class="item">
                        <button class="titulo" aria-expanded="false">¿Qué pasa si llueve?</button>
                        <div class="contenido">
                            <p>El evento se realiza en el Centro de Convenciones de Costa Rica, un recinto techado y climatizado. Las actividades se llevan a cabo con normalidad independientemente del clima.</p>
                        </div>
                    </div>
                    <div class="item">
                        <button class="titulo" aria-expanded="false">¿Puedo participar en varios torneos?</button>
                        <div class="contenido">
                            <p>Puedes inscribirte en una sola categoría. Si deseas participar en otro torneo, deberás completar una inscripción adicional, siempre que haya cupos disponibles.</p>
                        </div>
                    </div>
                    <div class="item">
                        <button class="titulo" aria-expanded="false">¿Dónde se realiza el evento?</button>
                        <div class="contenido">
                            <p>NEXUS GAMING 2027 se celebra en el Centro de Convenciones de Costa Rica, sábado 20 de marzo de 2027, de 9:00 a. m. a 8:00 p. m.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Reglamento del torneo  -->
    <section class="seccion reglamento" id="reglamento">
        <div class="contenedor">
            <h2 class="titulo-seccion">Reglamento del torneo</h2>
            <ul class="reglamento-lista">
                <li>La inscripción es gratuita y está abierta a personas entre 18 y 65 años.</li>
                <li>Cada participante puede inscribirse en una sola categoría de videojuego.</li>
                <li>El evento se realiza el sábado 20 de marzo de 2027, de 9:00 a. m. a 8:00 p. m., en el Centro de Convenciones de Costa Rica.</li>
                <li>Es obligatorio presentar cédula de identidad o documento que acredite la edad el día del evento.</li>
                <li>Los torneos se desarrollarán según el programa publicado en la sección Actividades.</li>
                <li>Se espera comportamiento respetuoso y deportivo en todo momento. Cualquier acto de agresión o trampa dará lugar a la descalificación inmediata.</li>
                <li>El cupo es limitado a 200 participantes. Las inscripciones se confirman por orden de recepción.</li>
                <li>El uso de equipos personales está sujeto a revisión del comité organizador.</li>
                <li>NEXUS GAMING no se responsabiliza por objetos personales perdidos o dañados durante el evento.</li>
                <li>Al inscribirte, aceptas este reglamento y las decisiones del comité organizador.</li>
            </ul>
        </div>
    </section>
<?php include "footer.php"; ?>