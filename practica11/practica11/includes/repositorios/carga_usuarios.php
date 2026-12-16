<?php

function buscarUsuario(string $identificador): ?array
{
    $identificador = trim($identificador);
    if ($identificador === '') {
        return null;
    }

    try {
        $mysqli = conectar_DB();

        $sql = "SELECT u.IdUsuario,
                       u.NomUsuario,
                       u.Clave,
                       u.Email,
                       u.Sexo,
                       u.FNacimiento,
                       u.Ciudad,
                       u.Pais,
                       u.Foto,
                       u.FRegistro,
                       u.Estilo AS id_estilo,
                       e.Nombre AS nombre_estilo,
                       e.Fichero AS fichero_estilo
                FROM usuarios u
                LEFT JOIN estilos e ON u.Estilo = e.IdEstilo
                WHERE u.Email = ? OR u.NomUsuario = ?
                LIMIT 1";

        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('ss', $identificador, $identificador);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $fila = $resultado->fetch_assoc();
        $stmt->close();

        if (!$fila) {
            return null;
        }

        return [
            'id'             => (int)$fila['IdUsuario'],
            'nombre'         => $fila['NomUsuario'],
            'password'       => $fila['Clave'],
            'email'          => $fila['Email'],
            'sexo'           => $fila['Sexo'],
            'fnacimiento'    => $fila['FNacimiento'],
            'ciudad'         => $fila['Ciudad'],
            'pais'           => $fila['Pais'],
            'foto'           => $fila['Foto'],
            'fregistro'      => $fila['FRegistro'],
            'id_estilo'      => $fila['id_estilo'] !== null ? (int)$fila['id_estilo'] : null,
            'estilo'         => $fila['fichero_estilo'] ?? null,
        ];
    } catch (Throwable $e) {
        error_log('Error en buscarUsuario: ' . $e->getMessage());
        return null;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

function buscarUsuarioPorId(int $idUsuario): ?array
{
    if ($idUsuario <= 0) {
        return null;
    }

    try {
        $mysqli = conectar_DB();

        $sql = "SELECT IdUsuario,
                       NomUsuario,
                       Email,
                       Sexo,
                       FNacimiento,
                       Ciudad,
                       Pais,
                       Foto,
                       FRegistro
                FROM usuarios
                WHERE IdUsuario = ?
                LIMIT 1";

        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('i', $idUsuario);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $fila = $resultado->fetch_assoc();
        $stmt->close();

        if (!$fila) {
            return null;
        }

        return [
            'id'          => (int)$fila['IdUsuario'],
            'nombre'      => $fila['NomUsuario'],
            'email'       => $fila['Email'],
            'sexo'        => $fila['Sexo'],
            'fnacimiento' => $fila['FNacimiento'],
            'ciudad'      => $fila['Ciudad'],
            'pais'        => $fila['Pais'],
            'foto'        => $fila['Foto'],
            'fregistro'   => $fila['FRegistro'],
        ];
    } catch (Throwable $e) {
        error_log('Error en buscarUsuarioPorId: ' . $e->getMessage());
        return null;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}


// Comprueba si ya existe otro usuario con ese nombre o email.
// $excluirId permite ignorar al propio usuario cuando modifica sus datos.
// Devuelve el mensaje de error o null si no hay duplicados.
function existeUsuarioOEmail(string $nomUsuario, string $email, int $excluirId = 0): ?string
{
    try {
        $mysqli = conectar_DB();
        $sql = "SELECT NomUsuario, Email
                FROM usuarios
                WHERE (NomUsuario = ? OR Email = ?) AND IdUsuario <> ?
                LIMIT 1";

        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('ssi', $nomUsuario, $email, $excluirId);
        $stmt->execute();
        $fila = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$fila) {
            return null;
        }
        if (mb_strtolower($fila['NomUsuario']) === mb_strtolower($nomUsuario)) {
            return 'El nombre de usuario "' . $nomUsuario . '" ya está en uso.';
        }
        return 'El correo electrónico "' . $email . '" ya está registrado.';
    } catch (Throwable $e) {
        error_log('Error en existeUsuarioOEmail: ' . $e->getMessage());
        return 'Error al comprobar si el usuario ya existe.';
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

//comprueba la contraseña de un usuario (admite hash de password_hash o texto plano de los datos de prueba)
function verificarClave(array $usuario, string $password): bool
{
    $claveGuardada = (string)($usuario['password'] ?? '');
    if ($claveGuardada === '' || $password === '') {
        return false;
    }
    return password_verify($password, $claveGuardada) || hash_equals($claveGuardada, $password);
}

//guarda la contraseña cifrada (se usa para cifrar las contraseñas de prueba en texto plano)
function actualizarClave(int $idUsuario, string $password): bool
{
    try {
        $mysqli = conectar_DB();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $mysqli->prepare("UPDATE usuarios SET Clave = ? WHERE IdUsuario = ?");
        $stmt->bind_param('si', $hash, $idUsuario);
        $stmt->execute();
        $stmt->close();
        return true;
    } catch (Throwable $e) {
        error_log('Error en actualizarClave: ' . $e->getMessage());
        return false;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

//normaliza los datos ya validados del formulario de usuario a los valores de las columnas
function valoresUsuario(array $datos): array
{
    $fecha  = trim((string)($datos['fecha_nacimiento'] ?? ''));
    $ciudad = trim((string)($datos['ciudad'] ?? ''));
    $pais   = trim((string)($datos['pais'] ?? ''));

    return [
        'nombre'      => trim((string)$datos['nombre']),
        'email'       => trim((string)$datos['email']),
        'sexo'        => (int)($datos['sexo'] ?? 0),
        'fnacimiento' => $fecha !== '' ? $fecha : null,
        'ciudad'      => $ciudad !== '' ? $ciudad : null,
        'pais'        => ($pais !== '' && ctype_digit($pais) && (int)$pais > 0) ? (int)$pais : null,
    ];
}

//registro de usuarios,, inserta el usuario y devuelve su Id o null si falla
function registrarUsuario(array $datos): ?int
{
    $v = valoresUsuario($datos);
    $claveHash = password_hash((string)($datos['password'] ?? ''), PASSWORD_DEFAULT);
    $foto      = !empty($datos['foto']) ? (string)$datos['foto'] : FOTO_PERFIL_DEFECTO;
    $estilo    = 1;

    try {
        $mysqli = conectar_DB();
        $sql = "INSERT INTO usuarios
                    (NomUsuario, Clave, Email, Sexo, FNacimiento, Ciudad, Pais, Foto, Estilo)
                VALUES
                    (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param(
            'sssissisi',
            $v['nombre'],
            $claveHash,
            $v['email'],
            $v['sexo'],
            $v['fnacimiento'],
            $v['ciudad'],
            $v['pais'],
            $foto,
            $estilo
        );
        $stmt->execute();
        $nuevoId = $stmt->affected_rows === 1 ? (int)$mysqli->insert_id : null;
        $stmt->close();

        return $nuevoId;
    } catch (Throwable $e) {
        error_log('Error en registrarUsuario: ' . $e->getMessage());
        return null;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

//modifica los datos del usuario. Si $nuevaClave o $nuevaFoto son null se mantienen las actuales.
function actualizarUsuario(int $idUsuario, array $datos, ?string $nuevaClave, ?string $nuevaFoto): bool
{
    $v = valoresUsuario($datos);

    try {
        $mysqli = conectar_DB();
        $sql = "UPDATE usuarios
                SET NomUsuario = ?, Email = ?, Sexo = ?, FNacimiento = ?, Ciudad = ?, Pais = ?
                WHERE IdUsuario = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param(
            'ssissii',
            $v['nombre'], $v['email'], $v['sexo'], $v['fnacimiento'], $v['ciudad'], $v['pais'], $idUsuario
        );
        $stmt->execute();
        $stmt->close();

        if ($nuevaClave !== null && $nuevaClave !== '') {
            $hash = password_hash($nuevaClave, PASSWORD_DEFAULT);
            $stmt = $mysqli->prepare("UPDATE usuarios SET Clave = ? WHERE IdUsuario = ?");
            $stmt->bind_param('si', $hash, $idUsuario);
            $stmt->execute();
            $stmt->close();
        }

        if ($nuevaFoto !== null) {
            $stmt = $mysqli->prepare("UPDATE usuarios SET Foto = ? WHERE IdUsuario = ?");
            $stmt->bind_param('si', $nuevaFoto, $idUsuario);
            $stmt->execute();
            $stmt->close();
        }

        return true;
    } catch (Throwable $e) {
        error_log('Error en actualizarUsuario: ' . $e->getMessage());
        return false;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

//rutas de todas las fotos (de anuncios y de perfil) de un usuario, para borrar los ficheros subidos
function rutasFotosDeUsuario(int $idUsuario): array
{
    try {
        $mysqli = conectar_DB();
        $sql = "SELECT f.Foto AS ruta FROM fotos f INNER JOIN anuncios a ON f.Anuncio = a.IdAnuncio WHERE a.Usuario = ?
                UNION
                SELECT FPrincipal FROM anuncios WHERE Usuario = ? AND FPrincipal IS NOT NULL
                UNION
                SELECT Foto FROM usuarios WHERE IdUsuario = ? AND Foto IS NOT NULL";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('iii', $idUsuario, $idUsuario, $idUsuario);
        $stmt->execute();
        $res = $stmt->get_result();
        $rutas = [];
        while ($fila = $res->fetch_row()) {
            $rutas[] = (string)$fila[0];
        }
        $stmt->close();
        return $rutas;
    } catch (Throwable $e) {
        error_log('Error en rutasFotosDeUsuario: ' . $e->getMessage());
        return [];
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

// Darse de baja: borra el usuario y todos sus datos dentro de una transacción.
// Los mensajes enviados o recibidos por el usuario se borran a mano 
// las fotos, mensajes y solicitudes de sus anuncios se borran
// solos al borrar los anuncios.
function eliminarUsuario(int $idUsuario): bool
{
    try {
        $mysqli = conectar_DB();
        $mysqli->begin_transaction();

        $stmt = $mysqli->prepare("DELETE FROM mensajes WHERE UsuOrigen = ? OR UsuDestino = ?");
        $stmt->bind_param('ii', $idUsuario, $idUsuario);
        $stmt->execute();
        $stmt->close();

        $stmt = $mysqli->prepare("DELETE FROM anuncios WHERE Usuario = ?");
        $stmt->bind_param('i', $idUsuario);
        $stmt->execute();
        $stmt->close();

        $stmt = $mysqli->prepare("DELETE FROM usuarios WHERE IdUsuario = ?");
        $stmt->bind_param('i', $idUsuario);
        $stmt->execute();
        $ok = $stmt->affected_rows === 1;
        $stmt->close();

        if (!$ok) {
            $mysqli->rollback();
            return false;
        }

        $mysqli->commit();
        return true;
    } catch (Throwable $e) {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            try {
                $mysqli->rollback();
            } catch (Throwable $ignorado) {
            }
        }
        error_log('Error en eliminarUsuario: ' . $e->getMessage());
        return false;
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}
