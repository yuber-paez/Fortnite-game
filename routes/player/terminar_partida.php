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

// Marcar la partida como TERMINADA (6)
$updPartida = $con->prepare("UPDATE partida SET id_estado = 6 WHERE id_partida = ?");
$updPartida->execute([$id_partida]);

// Reabrir sala para próximos jugadores
$updSala = $con->prepare("UPDATE salaa SET id_estado = 1 WHERE id_sala = ?");
$updSala->execute([$id_sala]);

// Resetear jugadores de esta partida (set vivo a 0)
$updPlayers = $con->prepare("UPDATE detalle SET vivo = 0 WHERE id_partida = ?");
$updPlayers->execute([$id_partida]);

// Opcional: limpiar estado a EN_ESPERA...
$updEstado = $con->prepare("UPDATE detalle SET id_estado = 4 WHERE id_partida = ?");
$updEstado->execute([$id_partida]);

echo "<script>alert('Partida terminada'); window.location='index.php';</script>";
exit;
