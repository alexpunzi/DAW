<?php
// Consultas e inserciones sobre la tabla mensajes.

// Convierte una fila de la consulta de mensajes en un array con nombres legibles
function filaAMensaje(array $fila): array
{
    return [
        'id'              => (int)$fila['IdMensaje'],
        'id_tmensaje'     => (int)$fila['TMensaje'],
        'tipo_mensaje'    => $fila['tipo_mensaje'],
        'texto'           => $fila['Texto'],
        'id_anuncio'      => (int)$fila['Anuncio'],
        'titulo_anuncio'  => $fila['titulo_anuncio'],
        'id_remitente'    => (int)$fila['UsuOrigen'],
        'remitente'       => $fila['remitente'],
        'email_remitente' => $fila['email_remitente'],
        'id_destinatario' => (int)$fila['UsuDestino'],
        'destinatario'    => $fila['destinatario'],
        'fecha'           => $fila['FRegistro'],
    ];
}

//ejecuta la consulta base de mensajes con una condición WHERE y un parámetro entero
function consultarMensajes(string $condicion, int $valor): array
{
    try {
        $mysqli = conectar_DB();

        $sql = "SELECT m.IdMensaje,
                       m.TMensaje,
                       tm.NomTMensaje AS tipo_mensaje,
                       m.Texto,
                       m.Anuncio,
                       a.Titulo AS titulo_anuncio,
                       m.UsuOrigen,
                       uo.NomUsuario AS remitente,
                       uo.Email AS email_remitente,
                       m.UsuDestino,
                       ud.NomUsuario AS destinatario,
                       m.FRegistro
                FROM mensajes m
                INNER JOIN tiposmensajes tm ON m.TMensaje = tm.IdTMensaje
                INNER JOIN anuncios a ON m.Anuncio = a.IdAnuncio
                INNER JOIN usuarios uo ON m.UsuOrigen = uo.IdUsuario
                INNER JOIN usuarios ud ON m.UsuDestino = ud.IdUsuario
                WHERE $condicion
                ORDER BY m.FRegistro DESC, m.IdMensaje DESC";

        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('i', $valor);
        $stmt->execute();
        $resultado = $stmt->get_result();

        $mensajes = [];
        while ($fila = $resultado->fetch_assoc()) {
            $mensajes[] = filaAMensaje($fila);
        }
        $stmt->close();

        return $mensajes;
    } catch (Throwable $e) {
        error_log('Error en consultarMensajes: ' . $e->getMessage());
        return [];
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

//mensajes recibidos en un anuncio concreto
function obtenerMensajesDeAnuncio(int $idAnuncio): array
{
    return $idAnuncio > 0 ? consultarMensajes('m.Anuncio = ?', $idAnuncio) : [];
}

//mensajes que ha enviado un usuario
function obtenerMensajesEnviados(int $idUsuario): array
{
    return $idUsuario > 0 ? consultarMensajes('m.UsuOrigen = ?', $idUsuario) : [];
}

//mensajes que ha recibido un usuario
function obtenerMensajesRecibidos(int $idUsuario): array
{
    return $idUsuario > 0 ? consultarMensajes('m.UsuDestino = ?', $idUsuario) : [];
}

// Un mensaje concreto (o null si no existe)
function buscarMensaje(int $idMensaje): ?array
{
    if ($idMensaje <= 0) {
        return null;
    }
    $mensajes = consultarMensajes('m.IdMensaje = ?', $idMensaje);
    return $mensajes[0] ?? null;
}

//inserta un mensaje. Devuelve el Id del mensaje o null si falla.
function insertarMensaje(int $tipo, string $texto, int $idAnuncio, int $idOrigen, int $idDestino): ?int
{
    try {
        $mysqli = conectar_DB();
        $stmt = $mysqli->prepare(
            "INSERT INTO mensajes (TMensaje, Texto, Anuncio, UsuOrigen, UsuDestino) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('isiii', $tipo, $texto, $idAnuncio, $idOrigen, $idDestino);
        $stmt->execute();
        $id = $stmt->affected_rows === 1 ? (int)$mysqli->insert_id : null;
        $stmt->close();

        return $id;
    } catch (Throwable $e) {
        error_log('Error en insertarMensaje: ' . $e->getMessage());
        return null;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}
