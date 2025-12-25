<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();

if (!isset($_SESSION['id_user'])) {
    die("Sesión inválida");
}

$id_partida = $_GET['id_partida'];
$id_sala = $_GET['id_sala'];

// Cambiar estado de partida a EN JUEGO (3)
$updPartida = $con->prepare("UPDATE partida SET id_estado = 3 WHERE id_partida = ?");
$updPartida->execute([$id_partida]);

// Cerrar la sala para que no entren nuevos
$updSala = $con->prepare("UPDATE salaa SET id_estado = 2 WHERE id_sala = ?");
$updSala->execute([$id_sala]);

header("Location: en_partida.php?id_sala=$id_sala&id_partida=$id_partida");
exit;
