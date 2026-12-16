<?php
//funciones para el contenido de la página principal que se lee de ficheros 

const FICHERO_ESCOGIDOS = __DIR__ . '/../../datos/anuncios_escogidos.txt'; 
const FICHERO_CONSEJOS     = __DIR__ . '/../../datos/consejos.json';
const CATEGORIAS_CONSEJO   = ['Compra', 'Venta'];
const IMPORTANCIAS_CONSEJO = ['Baja', 'Media', 'Alta'];


function leerAnunciosEscogidos(string $ruta = FICHERO_ESCOGIDOS): array
{
    //antes de leer se compreuba que el fichero existe y que este se puede leer 
    if(!is_file($ruta) || !is_readable($ruta)){
        error_log("No se puede leer el fichero de anuncios escogidos: $ruta"); 
        return []; 
    }

    $lineas = file($ruta, FILE_IGNORE_NEW_LINES); 
    if($lineas === false){
        return []; 
    }

    $escogidos = []; 
    $bloque = []; 

    foreach($lineas as $linea){
        $linea = trim($linea); 

        if($linea === '' || str_starts_with($linea, '#')){
            continue; 
        }

        if ($linea === '---') {
            $valido = validarBloqueEscogido($bloque);
            if ($valido !== null) {
                $escogidos[] = $valido;
            }
            $bloque = [];   // empezamos un bloque nuevo
            continue;
        }

        // Línea "CLAVE: valor"
        $partes = explode(':', $linea, 2);
        if (count($partes) !== 2) {
            continue;   // línea mal escrita: se ignora
        }

        $clave = strtoupper(trim($partes[0]));
        $valor = trim($partes[1]);

        if (in_array($clave, ['ID', 'EXPERTO', 'COMENTARIO'], true)) {
            $bloque[$clave] = $valor;
        }
    }

    return $escogidos;
    
}

//devuelve el bloque limpio, o null si le falta algo o el ID no es válido 
// Devuelve el bloque limpio, o null si le falta algo o el ID no es válido
function validarBloqueEscogido(array $bloque): ?array
{
    $id         = $bloque['ID'] ?? '';
    $experto    = $bloque['EXPERTO'] ?? '';
    $comentario = $bloque['COMENTARIO'] ?? '';

    if (!ctype_digit($id) || (int)$id <= 0 || $experto === '' || $comentario === '') {
        return null;
    }

    return [
        'id'         => (int)$id,
        'experto'    => $experto,
        'comentario' => $comentario,
    ];
}

function elegirAnuncioEscogido(): ?array
{
    $escogidos = leerAnunciosEscogidos(); 
    shuffle($escogidos); 

     foreach ($escogidos as $escogido) {
        // buscarAnuncio() ya existe en carga_anuncios.php: devuelve null si no lo encuentra
        $anuncio = buscarAnuncio($escogido['id']);

        if ($anuncio !== null) {
            return [
                'anuncio'    => $anuncio,               // datos de la BD (título, precio, foto...)
                'experto'    => $escogido['experto'],   // datos del fichero
                'comentario' => $escogido['comentario'],
            ];
        }
        // si no existe, el foreach pasa al siguiente
    }

    return null;   // ninguno de los del fichero existe
}

// Lee y valida el fichero JSON de consejos. Devuelve solo los consejos correctos.
function leerConsejos(string $ruta = FICHERO_CONSEJOS): array
{
    if (!is_file($ruta) || !is_readable($ruta)) {
        error_log("No se puede leer el fichero de consejos: $ruta");
        return [];
    }

    $contenido = file_get_contents($ruta);
    if ($contenido === false) {
        return [];
    }

    $datos = json_decode($contenido, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log('JSON de consejos no válido: ' . json_last_error_msg());
        return [];
    }

    if (!is_array($datos) || !array_is_list($datos)) {
        return [];
    }

    $consejos = [];
    foreach ($datos as $consejo) {
        if (!is_array($consejo)) {
            continue;
        }

        $categoria   = $consejo['categoria'] ?? null;
        $importancia = $consejo['importancia'] ?? null;
        $descripcion = $consejo['descripcion'] ?? null;

        if (!in_array($categoria, CATEGORIAS_CONSEJO, true)
            || !in_array($importancia, IMPORTANCIAS_CONSEJO, true)
            || !is_string($descripcion) || trim($descripcion) === '') {
            continue;
        }

        $consejos[] = [
            'categoria'   => $categoria,
            'importancia' => $importancia,
            'descripcion' => trim($descripcion),
        ];
    }

    return $consejos;
}

// Elige un consejo al azar, o null si no hay ninguno válido
function elegirConsejo(): ?array
{
    $consejos = leerConsejos();
    if (empty($consejos)) {
        return null;
    }

    return $consejos[array_rand($consejos)];
}