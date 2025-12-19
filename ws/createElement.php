<?php

require_once __DIR__ . '/models/Element.php';



$color = $_POST['color'] ?? '';
$marca = $_POST['marca'] ?? '';
$modelo = $_POST['modelo'] ?? '';
$velocidad = $_POST['velocidad'] ?? 0;
$caballaje = $_POST['caballaje'] ?? 0;
$plazas = $_POST['plazas'] ?? 0;


$elemento = new Element($color, $marca, $modelo, $velocidad, $caballaje, $plazas);




$archivo = 'elementos.txt';

$contenido = $elemento->tolson() . "\n---\n";

file_put_contents($archivo, $contenido, FILE_APPEND);




header('Content-Type: application/json');
echo $elemento->tolson();