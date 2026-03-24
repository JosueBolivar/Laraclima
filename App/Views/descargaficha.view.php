<?php
$ruta = $parameters['rutaarchivo'];
$archivo = basename($ruta);
$ruta = __DIR__ . $ruta;

if (file_exists($ruta)) {
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $archivo . '"');
    header('Content-Length: ' . filesize($ruta));
    readfile($ruta);
    exit;
} else {
    echo "Archivo no encontrado";
}