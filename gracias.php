<?php
/**

 * Recibe los datos por POST, los valida y muestra una confirmación personalizada.
 * Si se accede directamente sin enviar un formulario válido, redirige a contacto.php.
 */

// Validar que la solicitud sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contacto.php');
    exit();
}

// Arreglo de categorías de videojuegos autorizadas
$categoriasAutorizadas = [
    'Mario Kart World',
    'EA Sports FC 26',
    'Tekken 8',
    'Rocket League',
    'Fortnite',
    'Valorant'
];

// Obtener valores POST y comprobar que sean escalares antes de procesarlos
$nombreRaw = isset($_POST['nombre']) ? $_POST['nombre'] : null;
$correoRaw = isset($_POST['correo']) ? $_POST['correo'] : null;
$telefonoRaw = isset($_POST['telefono']) ? $_POST['telefono'] : null;
$edadRaw = isset($_POST['edad']) ? $_POST['edad'] : null;
$categoriaRaw = isset($_POST['categoria']) ? $_POST['categoria'] : null;
$terminosRaw = isset($_POST['terminos']) ? $_POST['terminos'] : null;

// Función auxiliar para validar que un valor sea escalar (string, int, float, bool)
function esEscalar($valor) {
    return is_scalar($valor);
}

// Validar que todos los campos requeridos estén presentes y sean escalares
$errores = [];

if ($nombreRaw === null || !esEscalar($nombreRaw) || trim((string)$nombreRaw) === '') { //!esEscalar($nombreRaw) comprueba que el dato sea un valor individual
    $errores[] = 'El nombre completo es obligatorio.';
}

if ($correoRaw === null || !esEscalar($correoRaw) || trim((string)$correoRaw) === '') {
    $errores[] = 'El correo electrónico es obligatorio.';
}

if ($telefonoRaw === null || !esEscalar($telefonoRaw) || trim((string)$telefonoRaw) === '') {
    $errores[] = 'El teléfono es obligatorio.';
}

if ($edadRaw === null || !esEscalar($edadRaw) || trim((string)$edadRaw) === '') {
    $errores[] = 'La edad es obligatoria.';
}

if ($categoriaRaw === null || !esEscalar($categoriaRaw) || trim((string)$categoriaRaw) === '') {
    $errores[] = 'Debes seleccionar una categoría o actividad.';
}

if ($terminosRaw === null || !esEscalar($terminosRaw) || trim((string)$terminosRaw) === '') {
    $errores[] = 'Debes aceptar el reglamento para inscribirte.';
}

// Si hay errores de presencia, redirigir sin mostrar confirmación
if (count($errores) > 0) {
    header('Location: contacto.php');
    exit();
}

// Sanitizar valores después de confirmar presencia y escalares
$nombre = htmlspecialchars(trim((string)$nombreRaw), ENT_QUOTES, 'UTF-8');
$correo = htmlspecialchars(trim((string)$correoRaw), ENT_QUOTES, 'UTF-8');
$telefono = htmlspecialchars(trim((string)$telefonoRaw), ENT_QUOTES, 'UTF-8');
$edad = htmlspecialchars(trim((string)$edadRaw), ENT_QUOTES, 'UTF-8');
$categoria = htmlspecialchars(trim((string)$categoriaRaw), ENT_QUOTES, 'UTF-8');
$terminos = htmlspecialchars(trim((string)$terminosRaw), ENT_QUOTES, 'UTF-8');

// Validaciones de contenido
if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'El correo electrónico no es válido.';
}

if (!preg_match('/^\d{8}$/', $telefono)) {
    $errores[] = 'El teléfono debe contener exactamente 8 dígitos.';
}

if (!is_numeric($edad) || !((int)$edad == (float)$edad) || (int)$edad < 18 || (int)$edad > 65) {
    $errores[] = 'La edad debe ser un número entero entre 18 y 65 años.';
}
//Comprueba si la categoría existe.
if (!in_array($categoria, $categoriasAutorizadas, true)) {
    $errores[] = 'La categoría seleccionada no es válida.';
}
//Agrega error cuando no se aceptan los terminos
if ($terminos !== 'on') {
    $errores[] = 'Debes aceptar el reglamento para inscribirte.';
}

// Si hay errores de contenido, redirigir sin mostrar confirmación
if (count($errores) > 0) {
    header('Location: contacto.php');
    exit();
}

// Incluir header compartido
include "header.php";
?>
    <main>
        <section class="portada confirmacion">
            <div class="contenedor">
                <div class="icono-confirmacion">&#10004;</div>
                <h1>¡Gracias, <?= $nombre ?>!</h1>
                <p>Tu inscripción para el torneo de <strong><?= $categoria ?></strong> ha sido recibida correctamente.</p>
                <p><strong>Fecha:</strong> Sábado 20 de marzo de 2027</p>
                <p><strong>Lugar:</strong> Centro de Convenciones de Costa Rica</p>
                <a href="index.php" class="btn">Volver al inicio</a>
            </div>
        </section>
    </main>
<?php include "footer.php"; ?>