<?php
// Operaciones (INSERT / UPDATE / DELETE) sobre anuncios y fotos.

//convierte los datos ya validados del formulario de anuncio a los valores de las columnas
function valoresAnuncio(array $d): array
{
    $nulo = static fn($v) => ($v === '' || $v === null) ? null : $v;
    return [
        'tanuncio'   => (int)$d['tipo_anuncio'],
        'tvivienda'  => (int)$d['tipo_vivienda'],
        'titulo'     => $d['titulo'],
        'precio'     => (float)str_replace(',', '.', $d['precio']),
        'texto'      => $d['descripcion'],
        'ciudad'     => $nulo($d['ciudad']),
        'pais'       => $nulo($d['pais']) === null ? null : (int)$d['pais'],
        'superficie' => $nulo($d['superficie']) === null ? null : (float)str_replace(',', '.', $d['superficie']),
        'hab'        => $nulo($d['habitaciones']) === null ? null : (int)$d['habitaciones'],
        'banos'      => $nulo($d['banos']) === null ? null : (int)$d['banos'],
        'planta'     => $nulo($d['planta']) === null ? null : (int)$d['planta'],
        'anyo'       => $nulo($d['ano_construccion']) === null ? null : (int)$d['ano_construccion'],
    ];
}

//inserta un anuncio nuevo del usuario. Devuelve el Id del anuncio o null.
function insertarAnuncio(int $idUsuario, array $datos): ?int
{
    $v = valoresAnuncio($datos);
    $alternativo = ''; // la columna es NOT NULL; se rellena al añadir la primera foto
    try {
        $mysqli = conectar_DB();
        $stmt = $mysqli->prepare(
            "INSERT INTO anuncios (TAnuncio, TVivienda, FPrincipal, Alternativo, Titulo, Precio, Texto,
                                   Ciudad, Pais, Superficie, NHabitaciones, NBanyos, Planta, Anyo, Usuario)
             VALUES (?, ?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            'iissdssidiiiii',
            $v['tanuncio'], $v['tvivienda'], $alternativo, $v['titulo'], $v['precio'], $v['texto'],
            $v['ciudad'], $v['pais'], $v['superficie'], $v['hab'], $v['banos'], $v['planta'], $v['anyo'],
            $idUsuario
        );
        $stmt->execute();
        $id = $stmt->affected_rows === 1 ? (int)$mysqli->insert_id : null;
        $stmt->close();
        return $id;
    } catch (Throwable $e) {
        error_log('Error en insertarAnuncio: ' . $e->getMessage());
        return null;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

//modifica un anuncio. El WHERE incluye el usuario para que nadie pueda modificar anuncios ajenos.
function actualizarAnuncio(int $idAnuncio, int $idUsuario, array $datos): bool
{
    $v = valoresAnuncio($datos);
    try {
        $mysqli = conectar_DB();
        $stmt = $mysqli->prepare(
            "UPDATE anuncios
             SET TAnuncio = ?, TVivienda = ?, Titulo = ?, Precio = ?, Texto = ?, Ciudad = ?, Pais = ?,
                 Superficie = ?, NHabitaciones = ?, NBanyos = ?, Planta = ?, Anyo = ?
             WHERE IdAnuncio = ? AND Usuario = ?"
        );
        $stmt->bind_param(
            'iisdssidiiiiii',
            $v['tanuncio'], $v['tvivienda'], $v['titulo'], $v['precio'], $v['texto'], $v['ciudad'],
            $v['pais'], $v['superficie'], $v['hab'], $v['banos'], $v['planta'], $v['anyo'],
            $idAnuncio, $idUsuario
        );
        $stmt->execute();
        $stmt->close();
        return true;
    } catch (Throwable $e) {
        error_log('Error en actualizarAnuncio: ' . $e->getMessage());
        return false;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

//borra un anuncio del usuario. Las fotos, mensajes y solicitudes del anuncio
// se borran solas gracias a las claves ajenas con ON DELETE CASCADE.
function eliminarAnuncio(int $idAnuncio, int $idUsuario): bool
{
    try {
        $mysqli = conectar_DB();
        $stmt = $mysqli->prepare("DELETE FROM anuncios WHERE IdAnuncio = ? AND Usuario = ?");
        $stmt->bind_param('ii', $idAnuncio, $idUsuario);
        $stmt->execute();
        $ok = $stmt->affected_rows === 1;
        $stmt->close();
        return $ok;
    } catch (Throwable $e) {
        error_log('Error en eliminarAnuncio: ' . $e->getMessage());
        return false;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

//inserta una foto en un anuncio. Si el anuncio todavía no tiene foto principal,
// esta foto pasa a ser la principal. Devuelve el Id de la foto o null.
function insertarFoto(int $idAnuncio, string $titulo, string $ruta, string $alternativo): ?int
{
    try {
        $mysqli = conectar_DB();
        $mysqli->begin_transaction();
        $stmt = $mysqli->prepare("INSERT INTO fotos (Titulo, Foto, Alternativo, Anuncio) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('sssi', $titulo, $ruta, $alternativo, $idAnuncio);
        $stmt->execute();
        $idFoto = (int)$mysqli->insert_id;
        $stmt->close();

        $stmt = $mysqli->prepare(
            "UPDATE anuncios SET FPrincipal = ?, Alternativo = ?
             WHERE IdAnuncio = ? AND (FPrincipal IS NULL OR FPrincipal = '')"
        );
        $stmt->bind_param('ssi', $ruta, $alternativo, $idAnuncio);
        $stmt->execute();
        $stmt->close();

        $mysqli->commit();
        return $idFoto;
    } catch (Throwable $e) {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->rollback();
        }
        error_log('Error en insertarFoto: ' . $e->getMessage());
        return null;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

//devuelve una foto junto con el anuncio y el dueño del anuncio, o null si no existe
function buscarFoto(int $idFoto): ?array
{
    if ($idFoto <= 0) {
        return null;
    }
    try {
        $mysqli = conectar_DB();
        $stmt = $mysqli->prepare(
            "SELECT f.IdFoto, f.Titulo, f.Foto, f.Alternativo, f.Anuncio,
                    a.Titulo AS titulo_anuncio, a.Usuario
             FROM fotos f
             INNER JOIN anuncios a ON f.Anuncio = a.IdAnuncio
             WHERE f.IdFoto = ?"
        );
        $stmt->bind_param('i', $idFoto);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$fila) {
            return null;
        }
        return [
            'id'             => (int)$fila['IdFoto'],
            'titulo'         => $fila['Titulo'],
            'ruta'           => $fila['Foto'],
            'alternativo'    => $fila['Alternativo'],
            'id_anuncio'     => (int)$fila['Anuncio'],
            'titulo_anuncio' => $fila['titulo_anuncio'],
            'id_usuario'     => (int)$fila['Usuario'],
        ];
    } catch (Throwable $e) {
        error_log('Error en buscarFoto: ' . $e->getMessage());
        return null;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}


function eliminarFoto(int $idFoto, int $idUsuario): bool
{
    $foto = buscarFoto($idFoto);
    if ($foto === null || $foto['id_usuario'] !== $idUsuario) {
        return false;
    }
    try {
        $mysqli = conectar_DB();
        $mysqli->begin_transaction();
        $stmt = $mysqli->prepare("DELETE FROM fotos WHERE IdFoto = ?");
        $stmt->bind_param('i', $idFoto);
        $stmt->execute();
        $ok = $stmt->affected_rows === 1;
        $stmt->close();

        //si la foto que se borra era la principal se pone la siguiente que quedaba en la base de datos
        $stmt = $mysqli->prepare(
            "UPDATE anuncios a
             LEFT JOIN (SELECT Anuncio, Foto, Alternativo FROM fotos
                        WHERE Anuncio = ? ORDER BY IdFoto LIMIT 1) otra ON otra.Anuncio = a.IdAnuncio
             SET a.FPrincipal = otra.Foto, a.Alternativo = COALESCE(otra.Alternativo, '')
             WHERE a.IdAnuncio = ? AND a.FPrincipal = ?"
        );
        $stmt->bind_param('iis', $foto['id_anuncio'], $foto['id_anuncio'], $foto['ruta']);
        $stmt->execute();
        $stmt->close();

        $mysqli->commit();
        return $ok;
    } catch (Throwable $e) {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->rollback();
        }
        error_log('Error en eliminarFoto: ' . $e->getMessage());
        return false;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

//inserta una solicitud de folleto impreso. Devuelve el Id de la solicitud o null.
function insertarSolicitud(array $s): ?int
{
    try {
        $mysqli = conectar_DB();
        $stmt = $mysqli->prepare(
            "INSERT INTO solicitudes (Anuncio, Texto, Nombre, Email, Direccion, Telefono, Color, Copias,
                                      Resolucion, Fecha, IColor, IPrecio, Coste)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            'issssssiisiid',
            $s['anuncio'], $s['texto'], $s['nombre'], $s['email'], $s['direccion'], $s['telefono'],
            $s['color'], $s['copias'], $s['resolucion'], $s['fecha'], $s['icolor'], $s['iprecio'], $s['coste']
        );
        $stmt->execute();
        $id = $stmt->affected_rows === 1 ? (int)$mysqli->insert_id : null;
        $stmt->close();
        return $id;
    } catch (Throwable $e) {
        error_log('Error en insertarSolicitud: ' . $e->getMessage());
        return null;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}