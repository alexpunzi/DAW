<?php

// Creo el documento
$dom = new DOMDocument('1.0', 'UTF-8');
$dom->formatOutput = true;

// Anuncio
$anuncio = $dom->createElement('anuncio');
$dom->appendChild($anuncio);

// Titulo
$titulo = $dom->createElement('titulo');
$titulo->appendChild($dom->createTextNode('Piso en Alicante'));
$anuncio->appendChild($titulo);

// Precio
$precio = $dom->createElement('precio');
$precio->appendChild($dom->createTextNode('200.000 €'));
$anuncio->appendChild($precio);

header('Content-Type: application/xml; charset=utf-8');
echo $dom->saveXML();