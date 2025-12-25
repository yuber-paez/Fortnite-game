<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();

$id_detalle = (int)$_GET['id_detalle'];

$res = $con->prepare("SELECT vivo, id_partida FROM detalle WHERE id_detalle = ?");
$res->execute([$id_detalle]);
$row = $res->fetch(PDO::FETCH_ASSOC);

$response = [];

if ($row && $row['vivo'] == 0) {
    $response['dead'] = true;
    echo json_encode($response);
    exit;
}

// ¿el jugador restante ganó?
// ¿existe partida terminada?
$chk = $con->prepare("SELECT part_winner FROM partida WHERE id_partida = ?");
$chk->execute([$row['id_partida']]);
$part = $chk->fetch(PDO::FETCH_ASSOC);

if ($part && $part['part_winner'] == $_SESSION['id_user']) {
    $response['winner'] = true;
}

echo json_encode($response);
