<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();

$id_detalle = (int)$_GET['id_detalle'];

$sql = $con->prepare("
    SELECT 
        100 - COALESCE(SUM(d.vida_quitada),0) AS vida
    FROM detalle det
    LEFT JOIN disparo d ON det.id_player = d.id_enemigo
    WHERE det.id_detalle = ?
    LIMIT 1
");

$sql->execute([$id_detalle]);
$row = $sql->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    "vida" => max(0, (int)$row["vida"])
]);
