<?php
require_once 'vendor/autoload.php';

// TWIG INITIALISIERUNG
$loader = new Twig\Loader\FilesystemLoader(__DIR__ . '/templates');
$twig = new Twig\Environment($loader);

// --- NEU: DEFINITION DES BASIS-PFADES ---
$basePath = 'http://www.servsix.de'; 
// Wenn Sie die Datei direkt im Root (http://localhost/) hätten, wäre dies leer: $basePath = '';

$twig->addGlobal('base_path', $basePath);

// --- ROUTING LOGIK ---

$requestUri = $_SERVER['REQUEST_URI'];
$path = parse_url($requestUri, PHP_URL_PATH);

// 1. Basis-Pfad entfernen, um nur den Routen-Teil zu erhalten:
$cleanPath = str_replace($basePath, '', $path);

// Entfernt den nachgestellten Schrägstrich (/) außer wenn es der Root-Pfad ist (/)
if ($cleanPath !== '/') {
    $cleanPath = rtrim($cleanPath, '/');
}


if ($cleanPath === '/' || $cleanPath === '') {

    echo $twig->render('index.html.twig', [
        'page_title' => 'Willkommen auf der Startseite'
    ]);

} elseif ($cleanPath === '/unternehmen') {
    
    echo $twig->render('unternehmen.html.twig', [
        'page_title' => 'Über uns'
    ]);

} elseif ($cleanPath === '/produkte') {

    echo $twig->render('produkte.html.twig', [
        'page_title' => 'Unsere Produkte',
    ]);

} elseif ($cleanPath === '/produkte/polykristaliner_diamant') {
    
    echo $twig->render('polykristaliner_diamant.html.twig', [
        'page_title' => 'Polykristaliner Diamant'
    ]);

} elseif ($cleanPath === '/produkte/polykristallines_kubisches_bornitrid') {
    
    echo $twig->render('polykristallines_kubisches_bornitrid.html.twig', [
        'page_title' => 'Polykristallines kubisches Bornitrid'
    ]);

} elseif ($cleanPath === '/produkte/diamant_cbn_koernung') {
    
    echo $twig->render('diamant_cbn_koernung.html.twig', [
        'page_title' => 'Diamant- / cBN-Körnung'
    ]);

} elseif ($cleanPath === '/produkte/mikro_koernung') {
    
    echo $twig->render('mikro_koernung.html.twig', [
        'page_title' => 'Mikro-Körnung'
    ]);

} elseif ($cleanPath === '/produkte/monokristalliner_diamant') {
    
    echo $twig->render('monokristalliner_diamant.html.twig', [
        'page_title' => 'Monokristalliner Diamant'
    ]);

} elseif ($cleanPath === '/rechtliches/impressum') {
    
    echo $twig->render('impressum.html.twig', [
        'page_title' => 'Impressum'
    ]);

} elseif ($cleanPath === '/rechtliches/datenschutz') {
    
    echo $twig->render('datenschutz.html.twig', [
        'page_title' => 'Datenschutz'
    ]);


} elseif ($cleanPath === '/rechtliches/agb') {
    
    echo $twig->render('agb.html.twig', [
        'page_title' => 'Allgemeine Geschäftsbedingungen'
    ]);


} else {
    // Andere URLs: 404 Fehler
    header("HTTP/1.0 404 Not Found");
    echo $twig->render('404.html.twig', [
        'page_title' => 'Seite nicht gefunden'
    ]);
}