<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();

//  Validar sesion
if (!isset($_SESSION['id_user'])) {
    die("Sesión no válida");
}

$id_user = (int) $_SESSION['id_user'];

// Validar id sala
if (empty($_GET['id_sala'])) {
    header("Location: index.php");
    exit;
}
$id_sala = (int) $_GET['id_sala'];

// 1) Verificar sala existente (prepared)
$verificar = $con->prepare("SELECT * FROM salaa WHERE id_sala = ?");
$verificar->execute([$id_sala]);
$sala = $verificar->fetch(PDO::FETCH_ASSOC);

if (!$sala) {
    echo "<script>alert('Sala inexistente'); window.location='index.php';</script>";
    exit;
}

$id_modo = $sala['id_modo'];
$estado_sala = (int)$sala['id_estado'];

// 2) Verificar si el jugador ya esta en la sala (detalle)
$verifJugador = $con->prepare("SELECT id_detalle, id_partida, vivo FROM detalle WHERE id_player = ? AND id_sala = ?");
$verifJugador->execute([$id_user, $id_sala]);
$jugadorSala = $verifJugador->fetch(PDO::FETCH_ASSOC);

// Bloquear jugador nuevo si la sala esta cerrada (asumimos id_estado != 1 significa cerrada)
if ($estado_sala != 1 && !$jugadorSala) {
    header("Location: salaCerrada.php");
    exit;
}

// 3) Contar jugadores (solo jugadores registrados en detalle para esta sala y partidas activas)
$contar = $con->prepare("SELECT COUNT(DISTINCT id_player) FROM detalle WHERE id_sala = ?");
$contar->execute([$id_sala]);
$total_jugadores = intval($contar->fetchColumn());

// Limite sala (5 por tu diseño). Si ya estas dentro, dejar pasar.
if ($total_jugadores >= 5 && !$jugadorSala) {
    echo "<script>alert('Sala llena'); window.location='index.php';</script>";
    exit;
}

// 4) Buscar partida ACTIVA para esta sala
// Buscamos una partida asociada a esta sala que esté EN ESPERA (4), EN JUEGO (3) o LISTO (5)
$buscarPartida = $con->prepare("
    SELECT p.id_partida, p.id_estado
    FROM partida p
    INNER JOIN detalle d ON d.id_partida = p.id_partida
    WHERE d.id_sala = ?
      AND p.id_estado IN (3,4,5)
    LIMIT 1
");
$buscarPartida->execute([$id_sala]);
$partida = $buscarPartida->fetch(PDO::FETCH_ASSOC);

// Si NO existe partida activa crearla
if (!$partida) {
    $crear = $con->prepare("INSERT INTO partida (part_time_start, id_estado) VALUES (NOW(), 4)"); // 4 = EN ESPERA...
    $crear->execute();
    $id_partida = $con->lastInsertId();
} else {
    $id_partida = (int)$partida['id_partida'];
}

// 5) Si el jugador no está registrado proceder a insertarlo
if (!$jugadorSala) {
    $insert = $con->prepare("
        INSERT INTO detalle (id_player, id_sala, id_partida, id_estado, vivo)
        VALUES (:user, :sala, :partida, :estado, 1)
    ");
    $insert->execute([
        ':user' => $id_user,
        ':sala' => $id_sala,
        ':partida' => $id_partida,
        ':estado' => 4 // EN ESPERA...
    ]);
} else {
    // Si ya existe el registro, podríamos asegurarnos que está apuntando a la partida activa.
    // Si el detalle referencia otra partida terminada, lo actualizamos para la actual.
    if ((int)$jugadorSala['id_partida'] !== (int)$id_partida) {
        $upd = $con->prepare("UPDATE detalle SET id_partida = ?, id_estado = ?, vivo = 1 WHERE id_detalle = ?");
        $upd->execute([$id_partida, 4, $jugadorSala['id_detalle']]);
    } else {
        // si ya está registrado en la misma partida, aseguramos vivo = 1
        $upd = $con->prepare("UPDATE detalle SET vivo = 1, id_estado = 4 WHERE id_detalle = ?");
        $upd->execute([$jugadorSala['id_detalle']]);
    }
}

//  Optional: si al unir un jugador la sala debía cerrarse para nuevos (ej. al iniciar) podrías:
// $con->prepare("UPDATE salaa SET id_estado = 2 WHERE id_sala = ?")->execute([$id_sala]);

// Redirigir a la vista de espera/partida
header("Location: en_espera.php?id_partida=$id_partida&id_sala=$id_sala");
exit;
