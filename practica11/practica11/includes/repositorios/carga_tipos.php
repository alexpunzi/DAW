<?php

//ejecuta una consulta de dos columnas (id, nombre) y devuelve un array id => nombre
function obtenerLista(string $sql): array
{
    try {
        $mysqli = conectar_DB();
        $resultado = $mysqli->query($sql);

        $lista = [];
        while ($fila = $resultado->fetch_row()) {
            $lista[(int)$fila[0]] = $fila[1];
        }
        $resultado->free();

        return $lista;
    } catch (Throwable $e) {
        error_log('Error en obtenerLista: ' . $e->getMessage());
        return [];
    } finally {
        if (isset($mysqli) && $mysqli instanceof mysqli) {
            $mysqli->close();
        }
    }
}

function obtenerTiposAnuncio(): array
{
    return obtenerLista("SELECT IdTAnuncio, NomTAnuncio FROM tiposanuncios ORDER BY IdTAnuncio");
}

function obtenerTiposVivienda(): array
{
    return obtenerLista("SELECT IdTVivienda, NomTVivienda FROM tiposviviendas ORDER BY IdTVivienda");
}

function obtenerTiposMensaje(): array
{
    return obtenerLista("SELECT IdTMensaje, NomTMensaje FROM tiposmensajes ORDER BY IdTMensaje");
}

function obtenerMapaPaises(): array
{
    return obtenerLista("SELECT IdPais, NomPais FROM paises ORDER BY NomPais");
}
