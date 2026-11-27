<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/lote.php';

Auth::requiereSesion();

$lotIdApi = 1013;
$equipoId = 2; // El que aparece en tu error
$loteModelo = new Lote();

echo "<h3>1. Buscando con la función del sistema (incluyendo eliminados):</h3>";
// OJO: Aquí usamos la misma función que tu controlador
$loteEncontrado = $loteModelo->obtenerPorLotIdApiConEliminados($lotIdApi, 1, $equipoId); 
// Suponiendo que sincroniza la línea 1. Cámbialo si es otra.
echo "<pre>";
print_r($loteEncontrado);
echo "</pre>";

echo "<h3>2. Consulta directa a la BD (sin importar la línea):</h3>";
$db = Database::getConexion();
$stmt = $db->prepare("SELECT id, lot_id_api, equipo_id, linea_id, nombre_lote, deleted_at FROM lotes WHERE lot_id_api = :lot");
$stmt->execute(['lot' => $lotIdApi]);
$resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>";
print_r($resultados);
echo "</pre>";