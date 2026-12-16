<?php
// Reglas de negocio sobre anuncios: propiedad y listas para los formularios.

require_once __DIR__ . '/../repositorios/carga_anuncios.php';
require_once __DIR__ . '/../repositorios/carga_tipos.php';

// ¿El anuncio pertenece al usuario? Se compara SIEMPRE por el Id de usuario de la BD.
function usuarioEsPropietarioDeAnuncio(int $idAnuncio, int $idUsuario): bool
{
    $anuncio = buscarAnuncio($idAnuncio);
    return $anuncio !== null && esPropietario($anuncio, $idUsuario);
}

// ¿El anuncio (ya cargado) pertenece al usuario?
function esPropietario(?array $anuncio, int $idUsuario): bool
{
    return $anuncio !== null && $idUsuario > 0 && (int)($anuncio['id_usuario'] ?? 0) === $idUsuario;
}

// Devuelve el anuncio solo si pertenece al usuario; si no, null
function anuncioDelUsuario(int $idAnuncio, int $idUsuario): ?array
{
    $anuncio = buscarAnuncio($idAnuncio);
    return esPropietario($anuncio, $idUsuario) ? $anuncio : null;
}

// Listas (id => nombre) que se usan para pintar y validar el formulario de anuncio
function listasAnuncio(): array
{
    return [
        'tipos_anuncio'  => obtenerTiposAnuncio(),
        'tipos_vivienda' => obtenerTiposVivienda(),
        'paises'         => obtenerMapaPaises(),
    ];
}

// Todas las fotos de un anuncio sin repetir: primero la principal y después las de la tabla fotos.
// Cada elemento: id (null para la principal si no está en la tabla fotos), titulo, ruta, alternativo.
function fotosDeAnuncio(array $anuncio): array
{
    $fotos = [];
    $rutasVistas = [];

    if (!empty($anuncio['foto_principal'])) {
        $idPrincipal = null;
        $tituloPrincipal = 'Foto principal';
        foreach (($anuncio['fotos'] ?? []) as $f) {
            if ($f['ruta'] === $anuncio['foto_principal']) {
                $idPrincipal = $f['id'];
                $tituloPrincipal = !empty($f['titulo']) ? $f['titulo'] : $tituloPrincipal;
                break;
            }
        }
        $fotos[] = [
            'id'          => $idPrincipal,
            'titulo'      => $tituloPrincipal,
            'ruta'        => $anuncio['foto_principal'],
            'alternativo' => !empty($anuncio['alternativo'])
                ? $anuncio['alternativo']
                : 'Foto principal de ' . $anuncio['titulo'],
            'principal'   => true,
        ];
        $rutasVistas[] = $anuncio['foto_principal'];
    }

    foreach (($anuncio['fotos'] ?? []) as $f) {
        if (in_array($f['ruta'], $rutasVistas, true)) {
            continue;
        }
        $rutasVistas[] = $f['ruta'];
        $fotos[] = [
            'id'          => $f['id'],
            'titulo'      => !empty($f['titulo']) ? $f['titulo'] : 'Foto adicional',
            'ruta'        => $f['ruta'],
            'alternativo' => !empty($f['alternativo'])
                ? $f['alternativo']
                : (!empty($f['titulo']) ? $f['titulo'] : $anuncio['titulo']),
            'principal'   => false,
        ];
    }

    return $fotos;
}
