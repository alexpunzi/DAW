<?php

require_once 'includes/bootstrap.php';

// Si no hay sesión iniciada, lo manda al index
$usuario = requiereUsuario();
$idUsuario = (int)$usuario['id'];

// Función de ayuda: crea <$nombre>$texto</$nombre> y lo cuelga de $padre.
// Usa createTextNode, así se escapan solos los caracteres como & o <.
function anadirElementoTexto(DOMDocument $dom, DOMElement $padre, string $nombre, ?string $texto): DOMElement
{
    $elemento = $dom->createElement($nombre);
    $elemento->appendChild($dom->createTextNode($texto ?? ''));
    $padre->appendChild($elemento);
    return $elemento;
}

// Convierte una fecha de la BD a formato ISO 8601 (o cadena vacía si no hay)
function fechaIso(?string $fecha): string
{
    return ($fecha !== null && $fecha !== '') ? date(DATE_ATOM, strtotime($fecha)) : '';
}

$dom = new DOMDocument('1.0', 'UTF-8');
$dom->formatOutput = true;

// 1. Raíz del documento: ExportacionUsuario
$raiz = $dom->createElement('ExportacionUsuario');
$raiz->setAttribute('fechaExportacion', date(DATE_ATOM));
$raiz->setAttribute('version', '1.0');
$dom->appendChild($raiz);

// 2. Datos del perfil (¡nunca la contraseña ni su hash!)
$paises = obtenerMapaPaises();
$sexos  = [1 => 'Hombre', 2 => 'Mujer'];

$nodoUsuario = $dom->createElement('Usuario');
$nodoUsuario->setAttribute('id', (string)$idUsuario);
$raiz->appendChild($nodoUsuario);

anadirElementoTexto($dom, $nodoUsuario, 'NombreUsuario', $usuario['nombre']);
anadirElementoTexto($dom, $nodoUsuario, 'Email', $usuario['email']);
anadirElementoTexto($dom, $nodoUsuario, 'Sexo', $sexos[(int)$usuario['sexo']] ?? '');
anadirElementoTexto($dom, $nodoUsuario, 'FechaNacimiento', $usuario['fnacimiento']);
anadirElementoTexto($dom, $nodoUsuario, 'Ciudad', $usuario['ciudad']);
anadirElementoTexto($dom, $nodoUsuario, 'Pais', $paises[(int)$usuario['pais']] ?? '');
anadirElementoTexto($dom, $nodoUsuario, 'Foto', $usuario['foto']);
anadirElementoTexto($dom, $nodoUsuario, 'FechaRegistro', fechaIso($usuario['fregistro']));

// 3. Anuncios del usuario, cada uno con sus fotos
$listaAnuncios = anunciosDeUsuario($idUsuario);

$nodoAnuncios = $dom->createElement('Anuncios');
$nodoAnuncios->setAttribute('total', (string)count($listaAnuncios));
$raiz->appendChild($nodoAnuncios);

foreach ($listaAnuncios as $resumen) {
    // anunciosDeUsuario() solo trae un resumen; buscarAnuncio() trae todo, fotos incluidas
    $anuncio = buscarAnuncio($resumen['id']);
    if ($anuncio === null) {
        continue;
    }

    $nodoAnuncio = $dom->createElement('Anuncio');
    $nodoAnuncio->setAttribute('id', (string)$anuncio['id']);
    $nodoAnuncio->setAttribute('tipo', $anuncio['tipo_anuncio']);
    $nodoAnuncios->appendChild($nodoAnuncio);

    $c = $anuncio['caracteristicas'];

    anadirElementoTexto($dom, $nodoAnuncio, 'Titulo', $anuncio['titulo']);
    anadirElementoTexto($dom, $nodoAnuncio, 'TipoVivienda', $anuncio['tipo_vivienda']);
    anadirElementoTexto($dom, $nodoAnuncio, 'Descripcion', $anuncio['descripcion']);
    anadirElementoTexto($dom, $nodoAnuncio, 'Precio', (string)$anuncio['precio']);
    anadirElementoTexto($dom, $nodoAnuncio, 'Ciudad', $anuncio['ciudad']);
    anadirElementoTexto($dom, $nodoAnuncio, 'Pais', $anuncio['pais']);
    anadirElementoTexto($dom, $nodoAnuncio, 'Superficie', (string)$c['superficie']);
    anadirElementoTexto($dom, $nodoAnuncio, 'Habitaciones', (string)$c['habitaciones']);
    anadirElementoTexto($dom, $nodoAnuncio, 'Banyos', (string)$c['banos']);
    anadirElementoTexto($dom, $nodoAnuncio, 'Planta', $c['planta']);
    anadirElementoTexto($dom, $nodoAnuncio, 'AnyoConstruccion', (string)$c['ano_construccion']);
    anadirElementoTexto($dom, $nodoAnuncio, 'FechaRegistro', fechaIso($anuncio['fecha']));

    $fotoPrincipal = anadirElementoTexto($dom, $nodoAnuncio, 'FotoPrincipal', $anuncio['foto_principal']);
    $fotoPrincipal->setAttribute('alternativo', $anuncio['alternativo'] ?? '');

    $nodoFotos = $dom->createElement('Fotos');
    $nodoFotos->setAttribute('total', (string)count($anuncio['fotos']));
    $nodoAnuncio->appendChild($nodoFotos);

    foreach ($anuncio['fotos'] as $foto) {
        $nodoFoto = $dom->createElement('Foto');
        $nodoFoto->setAttribute('id', (string)$foto['id']);
        $nodoFotos->appendChild($nodoFoto);

        anadirElementoTexto($dom, $nodoFoto, 'Titulo', $foto['titulo']);
        anadirElementoTexto($dom, $nodoFoto, 'TextoAlternativo', $foto['alternativo']);
        anadirElementoTexto($dom, $nodoFoto, 'Fichero', $foto['ruta']);
    }
}

// 4. Mensajes enviados y recibidos
$enviados  = obtenerMensajesEnviados($idUsuario);
$recibidos = obtenerMensajesRecibidos($idUsuario);

$nodoMensajes = $dom->createElement('Mensajes');
$nodoMensajes->setAttribute('total', (string)(count($enviados) + count($recibidos)));
$raiz->appendChild($nodoMensajes);

// Recorremos las dos listas indicando la dirección de cada una
$grupos = ['enviado' => $enviados, 'recibido' => $recibidos];

foreach ($grupos as $direccion => $mensajes) {
    foreach ($mensajes as $mensaje) {
        $nodoMensaje = $dom->createElement('Mensaje');
        $nodoMensaje->setAttribute('id', (string)$mensaje['id']);
        $nodoMensaje->setAttribute('direccion', $direccion);
        $nodoMensaje->setAttribute('anuncioId', (string)$mensaje['id_anuncio']);
        $nodoMensajes->appendChild($nodoMensaje);

        anadirElementoTexto($dom, $nodoMensaje, 'Tipo', $mensaje['tipo_mensaje']);
        anadirElementoTexto($dom, $nodoMensaje, 'TituloAnuncio', $mensaje['titulo_anuncio']);
        anadirElementoTexto($dom, $nodoMensaje, 'Remitente', $mensaje['remitente']);
        anadirElementoTexto($dom, $nodoMensaje, 'Destinatario', $mensaje['destinatario']);
        anadirElementoTexto($dom, $nodoMensaje, 'Texto', $mensaje['texto']);
        anadirElementoTexto($dom, $nodoMensaje, 'Fecha', fechaIso($mensaje['fecha']));
    }
}

// 5. Cabeceras para que el navegador descargue el fichero
$nombreFichero = 'exportacion_usuario_' . $idUsuario . '.xml';
header('Content-Type: application/xml; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $nombreFichero . '"');

echo $dom->saveXML();
exit;
