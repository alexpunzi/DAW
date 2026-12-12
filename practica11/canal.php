<?php

require_once 'includes/bootstrap.php';

$formato = $_GET['formato'] ?? 'rss';
$anuncios = obtenerUltimosAnuncios(5);

if ($formato == 'atom') {

    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->formatOutput = true;

    $feed = $dom->createElementNS('http://www.w3.org/2005/Atom', 'feed');
    $dom->appendChild($feed);

    $title = $dom->createElement('title');
    $title->appendChild($dom->createTextNode('PI - Pisos e Inmuebles'));
    $feed->appendChild($title);

    $id = $dom->createElement('id');
    $id->appendChild($dom->createTextNode('http://localhost/DAW_practicaOptativa2/index.php'));
    $feed->appendChild($id);

    $author = $dom->createElement('author');
    $feed->appendChild($author);

    $name = $dom->createElement('name');
    $name->appendChild($dom->createTextNode('PI - Pisos e Inmuebles'));
    $author->appendChild($name);

    $link = $dom->createElement('link');
    $link->setAttribute('rel', 'self');
    $link->setAttribute('href', 'http://localhost/DAW_practicaOptativa2/canal.php?formato=atom');
    $feed->appendChild($link);

    $updated = $dom->createElement('updated');
    $fechaFeed = count($anuncios) > 0 ? strtotime($anuncios[0]['fecha']) : time();
    $updated->appendChild($dom->createTextNode(date(DATE_ATOM, $fechaFeed)));
    $feed->appendChild($updated);

    foreach ($anuncios as $anuncio) {

        $urlAnuncio = 'http://localhost/DAW_practicaOptativa2/anuncio.php?id=' . $anuncio['id'];

        $entry = $dom->createElement('entry');
        $feed->appendChild($entry);

        $title = $dom->createElement('title');
        $title->appendChild($dom->createTextNode($anuncio['titulo']));
        $entry->appendChild($title);

        $id = $dom->createElement('id');
        $id->appendChild($dom->createTextNode($urlAnuncio));
        $entry->appendChild($id);

        $link = $dom->createElement('link');
        $link->setAttribute('rel', 'alternate');
        $link->setAttribute('href', $urlAnuncio);
        $entry->appendChild($link);

        $updated = $dom->createElement('updated');
        $updated->appendChild($dom->createTextNode(date(DATE_ATOM, strtotime($anuncio['fecha']))));
        $entry->appendChild($updated);

        $summary = $dom->createElement('summary');
        $summary->appendChild($dom->createTextNode($anuncio['descripcion']));
        $entry->appendChild($summary);

    }

    header('Content-Type: application/xml; charset=utf-8');
    echo $dom->saveXML();
    exit;

}

$dom = new DOMDocument('1.0', 'UTF-8');
$dom->formatOutput = true;

$rss = $dom->createElement('rss');
$rss->setAttribute('version', '2.0');
$dom->appendChild($rss);

$channel = $dom->createElement('channel');
$rss->appendChild($channel);

$title = $dom->createElement('title');
$title->appendChild($dom->createTextNode('PI - Pisos e Inmuebles'));
$channel->appendChild($title);

$description = $dom->createElement('description');
$description->appendChild($dom->createTextNode('Últimos anuncios publicados'));
$channel->appendChild($description);

$link = $dom->createElement('link');
$link->appendChild($dom->createTextNode('http://localhost/DAW_practicaOptativa2/index.php'));
$channel->appendChild($link);

foreach ($anuncios as $anuncio) {

    $item = $dom->createElement('item');
    $channel->appendChild($item);

    $title = $dom->createElement('title');
    $title->appendChild($dom->createTextNode($anuncio['titulo']));
    $item->appendChild($title);

    $link = $dom->createElement('link');
    $urlAnuncio = 'http://localhost/DAW_practicaOptativa2/anuncio.php?id=' . $anuncio['id'];
    $link->appendChild($dom->createTextNode($urlAnuncio));
    $item->appendChild($link);

    $description = $dom->createElement('description');
    $description->appendChild($dom->createTextNode($anuncio['descripcion']));
    $item->appendChild($description);

    $guid = $dom->createElement('guid');
    $guid->appendChild($dom->createTextNode($urlAnuncio));
    $item->appendChild($guid);

    $pubDate = $dom->createElement('pubDate');
    $pubDate->appendChild($dom->createTextNode(date(DATE_RSS, strtotime($anuncio['fecha']))));
    $item->appendChild($pubDate);

}

header('Content-Type: application/xml; charset=utf-8');
echo $dom->saveXML();