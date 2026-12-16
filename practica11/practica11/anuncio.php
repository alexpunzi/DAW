<?php
require_once 'includes/bootstrap.php';

// Exigir usuario identificado para ver el detalle
$usuario = requiereUsuario();

// Identificador recibido por la URL (si no es un entero positivo, no hay anuncio)
$id      = leerId(get('id'));
$anuncio = ($id !== null) ? buscarAnuncio($id) : null;

if ($anuncio === null) {
    http_response_code(404);
}
if ($anuncio !== null) {
    $visitados = [];
    
    //leer cookie previa si existe
    if (!empty($_COOKIE['ultimos_visitados'])) {
        $raw = json_decode($_COOKIE['ultimos_visitados'], true);
        if (is_array($raw)) {
            foreach ($raw as $val) {
                $vId = leerId($val);
                if ($vId !== null && buscarAnuncio($vId) !== null && !in_array($vId, $visitados, true)) {
                    $visitados[] = $vId;
                }
            }
        }
    }
    
    //si el ID ya existía en la lista, lo quitamos para ponerlo al principio
    $pos = array_search($id, $visitados, true);
    if ($pos !== false) {
        unset($visitados[$pos]);
    }
    
    //insertar el ID actual al principio
    array_unshift($visitados, $id);
    
    // 4. Limitar a un máximo de 4 anuncios
    $visitados = array_slice(array_values($visitados), 0, 4);
    
    //guardar la cookie por 1 semana (7 días)
    setcookie('ultimos_visitados', json_encode($visitados), [
        'expires'  => time() + (7 * 24 * 60 * 60),
        'path'     => '/',
        'httponly' => true,
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);
}

// El propietario no puede enviarse mensajes a sí mismo: se le muestran sus opciones de gestión
$esMiAnuncio = esPropietario($anuncio, (int)$usuario['id']);

$title          = $anuncio ? "Detalle del anuncio - " . $anuncio['titulo'] : "Anuncio no encontrado";
$esPartePrivada = estaIdentificado(); // menú privado solo si hay usuario identificado

require_once "includes/layout/cabecera.php";
require_once "includes/layout/inicio.php";
?>

<?php if ($anuncio === null): ?>
    <section>
        <h2>Anuncio no encontrado</h2>
        <p>El anuncio que buscas no existe o el identificador no es válido.</p>
        <p><a href="<?= e(urlInicio()); ?>">Volver a la página de inicio</a></p>
    </section>
<?php else: ?>
    <?php
    $idAnuncio = $id;
    require "includes/layout/ficha_anuncio.php";
    ?>

    <?php if ($esMiAnuncio): ?>
        <section class="conBorde">
            <p>
                <span class="material-symbols-outlined" aria-hidden="true">info</span>
                Este anuncio es tuyo.
            </p>
            <p>
                <a href="<?= e(urlPrivada('mensaje_anuncio.php', ['id' => $id])); ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                    Ver mensajes recibidos
                </a>
                &nbsp;|&nbsp;
                <a href="<?= e(urlPrivada('modificar_anuncio.php', ['id' => $id])); ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">edit</span>
                    Modificar anuncio
                </a>
                &nbsp;|&nbsp;
                <a href="<?= e(urlPrivada('anadir_foto.php', ['anuncio' => $id])); ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">add_a_photo</span>
                    Añadir foto
                </a>
                &nbsp;|&nbsp;
                <a href="<?= e(urlPrivada('eliminar_anuncio.php', ['id' => $id])); ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                    Eliminar anuncio
                </a>
            </p>
        </section>
    <?php else: ?>
        <form action="mensaje.php" method="get">
            <input type="hidden" name="id" value="<?= (int)$id; ?>">
            <button type="submit">
                <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                Enviar mensaje
            </button>
        </form>
    <?php endif; ?>
<?php endif; ?>

<?php
require_once "includes/layout/pie.php";
?>