<?php
require_once 'includes/bootstrap.php';
require_once "includes/servicios/folletos.php";
require_once "includes/validaciones/valida_folleto.php";

$usuario = requiereUsuario();

// Solo se llega aquí enviando el formulario de solicitud
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('solicitar_folleto.php');
}

// Datos recibidos 
$campos = ['nombre', 'apellidos', 'correo', 'telefono', 'calle', 'numero', 'puerta', 'piso', 'cp',
           'localidad', 'provincia', 'pais', 'anuncio', 'texto_adicional', 'color_portada',
           'num_copias', 'resolucion', 'fecha_recepcion', 'tipo_impresion', 'imprimir_precio'];

$d = [];
foreach ($campos as $campo) {
    $d[$campo] = post($campo);
}

$misAnuncios = anunciosDeUsuario((int)$usuario['id']);
$paisesBD    = obtenerMapaPaises();
$errores     = validarSolicitudFolleto($d, $paisesBD, array_column($misAnuncios, 'id'));

// Con errores: se vuelve al formulario con los datos ya escritos
if (!empty($errores)) {
    // El texto adicional se recorta para no superar el tamaño máximo de una URL
    $d['texto_adicional'] = mb_substr($d['texto_adicional'], 0, 300);
    redirigir('solicitar_folleto.php', $d + ['errores' => implode('|', $errores)]);
}

// Coste calculado con las fotos reales del anuncio
$anuncio  = buscarAnuncio((int)$d['anuncio']);
$copias   = (int)$d['num_copias'];
$dpi      = (int)$d['resolucion'];
$esColor  = ($d['tipo_impresion'] === 'color');
$resumenCostes = calcularResumenFolleto(count(fotosDeAnuncio($anuncio)), $dpi, $esColor, $copias);
$paginas  = $resumenCostes['paginas'];
$fotos    = $resumenCostes['fotos'];
$unitario = $resumenCostes['unitario'];
$total    = $resumenCostes['total'];

$nombrePais = $paisesBD[(int)$d['pais']];
$direccion  = $d['calle'] . ' ' . $d['numero']
    . ($d['piso'] !== '' ? ', piso ' . $d['piso'] : '')
    . ', puerta ' . $d['puerta']
    . '. ' . $d['cp'] . ' ' . $d['localidad'] . ' (' . $d['provincia'] . ', ' . $nombrePais . ')';

// INSERT de la solicitud en la base de datos
$idSolicitud = insertarSolicitud([
    'anuncio'    => (int)$d['anuncio'],
    'texto'      => $d['texto_adicional'] !== '' ? $d['texto_adicional'] : null,
    'nombre'     => mb_substr($d['nombre'] . ' ' . $d['apellidos'], 0, 200),
    'email'      => $d['correo'],
    'direccion'  => mb_substr($direccion, 0, 255),
    'telefono'   => $d['telefono'] !== '' ? $d['telefono'] : null,
    'color'      => $d['color_portada'],
    'copias'     => $copias,
    'resolucion' => $dpi,
    'fecha'      => $d['fecha_recepcion'] !== '' ? $d['fecha_recepcion'] : null,
    'icolor'     => $esColor ? 1 : 0,
    'iprecio'    => $d['imprimir_precio'] === 'si' ? 1 : 0,
    'coste'      => round($total, 2),
]);

if ($idSolicitud === null) {
    $d['texto_adicional'] = mb_substr($d['texto_adicional'], 0, 300);
    redirigir('solicitar_folleto.php', $d + ['errores' => 'No se pudo registrar la solicitud en la base de datos. Inténtalo de nuevo.']);
}

$title          = "Solicitud de folleto registrada";
$esPartePrivada = true;

require_once "includes/layout/cabecera.php";
require_once "includes/layout/inicio.php";
?>

<section>
    <h2>Solicitud de folleto registrada</h2>

    <section class="alerta-exito" role="alert">
        <p>¡Tu solicitud de folleto publicitario se ha registrado correctamente! (solicitud nº <?= (int)$idSolicitud; ?>)</p>
    </section>

    <h3>Datos de la solicitud</h3>
    <dl>
        <dt>Solicitante</dt>
        <dd><?= e($d['nombre'] . ' ' . $d['apellidos']); ?></dd>

        <dt>Contacto</dt>
        <dd><?= e($d['correo'] . ($d['telefono'] !== '' ? ' · ' . $d['telefono'] : '')); ?></dd>

        <dt>Dirección de envío</dt>
        <dd><?= e($direccion); ?></dd>

        <dt>Anuncio</dt>
        <dd>
            <a href="<?= e(urlPrivada('ver_anuncio.php', ['id' => $anuncio['id']])); ?>"><?= e($anuncio['titulo']); ?></a>
        </dd>

        <dt>Texto adicional</dt>
        <dd><?= $d['texto_adicional'] !== '' ? nl2br(e($d['texto_adicional'])) : 'Ninguno'; ?></dd>

        <dt>Color de la portada</dt>
        <dd>
            <span style="display:inline-block;width:1em;height:1em;border:1px solid #000;background:<?= e($d['color_portada']); ?>" aria-hidden="true"></span>
            <?= e($d['color_portada']); ?>
        </dd>

        <dt>Resolución</dt>
        <dd><?= (int)$dpi; ?> dpi</dd>

        <dt>Tipo de impresión</dt>
        <dd><?= $esColor ? 'A todo color' : 'Blanco y negro'; ?></dd>

        <dt>Imprimir el precio del anuncio</dt>
        <dd><?= $d['imprimir_precio'] === 'si' ? 'Sí' : 'No'; ?></dd>

        <dt>Fecha aproximada de recepción</dt>
        <dd><?= $d['fecha_recepcion'] !== '' ? e(date('d/m/Y', strtotime($d['fecha_recepcion']))) : 'Sin especificar'; ?></dd>

        <dt>Número de copias</dt>
        <dd><?= (int)$copias; ?></dd>
    </dl>

    <h3>Coste del folleto</h3>
    <p>
        Calculado con las <?= (int)$fotos; ?> foto(s) del anuncio, que ocupan <?= (int)$paginas; ?> página(s)
        (<?= FOTOS_POR_PAGINA; ?> fotos por página).
    </p>
    <ul>
        <li><strong>Precio unitario:</strong> <?= euros($unitario); ?></li>
        <li><strong>Copias:</strong> <?= (int)$copias; ?></li>
        <li><strong>Coste final:</strong> <?= euros($total); ?></li>
    </ul>
</section>

<?php
require_once "includes/layout/pie.php";
?>
