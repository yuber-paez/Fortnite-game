<?php
$host = 'localhost';
$dbname = 'fortnite';
$username = 'root';
$password = '';

header('Content-Type: application/json; charset=utf-8');

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Configurable
    define('POINTS_PER_KILL', 10);
    define('POINTS_FOR_WIN', 50);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $enemigo = (int) trim($_POST['enemigo']);
        $id_arma = (int) trim($_POST['arma']);
        $disparo = trim($_POST['disparo']);
        $id_detalle = (int) trim($_POST['id_detalle']);

        if (empty($enemigo) || empty($id_arma) || empty($disparo) || empty($id_detalle)) {
            echo json_encode(['error' => 'Todos los campos son obligatorios']);
            exit;
        }

        if (!in_array($disparo, ['cabeza', 'cuerpo'])) {
            echo json_encode(["error" => "Tipo de disparo inválido"]);
            exit;
        }

        // Obtener daño del arma
        $sql = $pdo->prepare("SELECT arma_dano_cabeza, arma_dano_cuerpo FROM armas WHERE id_arma = ?");
        $sql->execute([$id_arma]);
        $armaData = $sql->fetch(PDO::FETCH_ASSOC);

        if (!$armaData) {
            echo json_encode(["error" => "Arma no encontrada"]);
            exit;
        }

        $danio = ($disparo === "cabeza") ? (int)$armaData['arma_dano_cabeza'] : (int)$armaData['arma_dano_cuerpo'];

        // Insertar disparo
        $stmt = $pdo->prepare("INSERT INTO disparo (id_arma_usada, time, vida_quitada, id_enemigo, id_detalle) VALUES (?, CURRENT_TIMESTAMP(), ?, ?, ?)");
        $stmt->execute([$id_arma, $danio, $enemigo, $id_detalle]);

        // Obtener info de partida
        $partida = $pdo->prepare("SELECT id_partida, id_sala, id_player FROM detalle WHERE id_detalle = ?");
        $partida->execute([$id_detalle]);
        $datosPartida = $partida->fetch(PDO::FETCH_ASSOC);

        if (!$datosPartida) {
            echo json_encode(['error' => 'Detalle de shooter no encontrado']);
            exit;
        }

        $id_partida = (int)$datosPartida['id_partida'];
        $id_sala = (int)$datosPartida['id_sala'];
        $killer_player_id = (int)$datosPartida['id_player'];

        // Validar muerte
        $validar_muerte = $pdo->prepare("
            SELECT d.id_enemigo, SUM(d.vida_quitada) AS total_dano
            FROM disparo d
            INNER JOIN detalle det ON d.id_detalle = det.id_detalle
            WHERE d.id_enemigo = ? AND det.id_partida = ?
            GROUP BY d.id_enemigo
            HAVING total_dano >= 100
        ");
        $validar_muerte->execute([$enemigo, $id_partida]);
        $muerto = $validar_muerte->fetch(PDO::FETCH_ASSOC);

        // ============================
        //      SI MATASTE A ALGUIEN
        // ============================
        if ($muerto) {

            $pdo->beginTransaction();
            try {
                // Marcar muerto
                $detEn = $pdo->prepare("UPDATE detalle SET vivo = 0 WHERE id_player = ? AND id_partida = ?");
                $detEn->execute([$enemigo, $id_partida]);

                // actualiza perdedor
                $pdo->prepare("UPDATE partida SET part_perdedor = ? WHERE id_partida = ?")
                    ->execute([$enemigo, $id_partida]);

                // sumar puntos killer
                $pdo->prepare("UPDATE user SET user_puntos = user_puntos + ? WHERE id_user = ?")
                    ->execute([POINTS_PER_KILL, $killer_player_id]);

                // update kills partida
                $pdo->prepare("UPDATE partida SET part_kills = part_kills + 1 WHERE id_partida = ?")
                    ->execute([$id_partida]);

                // nombre enemigo
                $name = $pdo->prepare("SELECT user_username FROM user WHERE id_user = ?");
                $name->execute([$enemigo]);
                $enemy_username = $name->fetchColumn() ?: 'Jugador';

                // contar vivos
                $countVivos = $pdo->prepare("SELECT COUNT(*) FROM detalle WHERE id_sala = ? AND id_partida = ? AND vivo = 1");
                $countVivos->execute([$id_sala, $id_partida]);
                $numVivos = (int)$countVivos->fetchColumn();

                $response = [
                    "message" => "🔥 Mataste a $enemy_username",
                    "points_awarded" => POINTS_PER_KILL,
                    "winner" => false
                ];

                // =============================
                //   SI SOLO QUEDA 1 VIVO
                // =============================
                // Aseguramos que haya al menos una muerte real para evitar triggers al inicio
                $countMuertos = $pdo->prepare("SELECT COUNT(*) FROM detalle WHERE id_sala = ? AND id_partida = ? AND vivo = 0");
                $countMuertos->execute([$id_sala, $id_partida]);
                $numMuertos = (int)$countMuertos->fetchColumn();

                if ($numVivos == 1 && $numMuertos >= 1) {

                    $win = $pdo->prepare("SELECT id_player FROM detalle WHERE id_sala = ? AND id_partida = ? AND vivo = 1 LIMIT 1");
                    $win->execute([$id_sala, $id_partida]);
                    $winner_id = $win->fetchColumn();

                    if ($winner_id) {

                        // Marcar ganador
                        $pdo->prepare("UPDATE partida SET part_winner = ?, part_time_end = CURRENT_TIMESTAMP(), part_puntos = part_puntos + ? WHERE id_partida = ?")
                            ->execute([$winner_id, POINTS_FOR_WIN, $id_partida]);

                        // sumar puntos usuario
                        $pdo->prepare("UPDATE user SET user_puntos = user_puntos + ? WHERE id_user = ?")
                            ->execute([POINTS_FOR_WIN, $winner_id]);
                    }

                    // 👉 Aquí el redirect correcto al endpoint que cierra la partida
                    $response['redirect'] = "terminar_partida.php?id_partida=$id_partida&id_sala=$id_sala";
                    $response['winner'] = true;
                    $response['winner_id'] = $winner_id;
                    // **AÑADIMOS siempre winner_message y puntos** para evitar undefined en frontend
                    $response['winner_message'] = "🏆 ¡Ganador: usuario $winner_id! +" . POINTS_FOR_WIN . " puntos";
                    $response['points_for_win'] = POINTS_FOR_WIN;

                    // Commit y enviar respuesta inmediata para que el front actúe
                    $pdo->commit();
                    echo json_encode($response);
                    exit;
                }

                $pdo->commit();
                echo json_encode($response);
                exit;
            } catch (Exception $e) {
                $pdo->rollBack();
                echo json_encode(['error' => 'Error en transacción: ' . $e->getMessage()]);
                exit;
            }
        }

        // ==========================
        //   ¿ME MATARON A MI?
        // ==========================
        $soyYo = $pdo->prepare("SELECT vivo FROM detalle WHERE id_detalle = ?");
        $soyYo->execute([$id_detalle]);
        $estado = $soyYo->fetch(PDO::FETCH_ASSOC);

        if ($estado && (int)$estado['vivo'] === 0) {
            echo json_encode([
                "dead" => true,
                "redirect" => "index.php",
                "message" => "💀 ¡Has sido eliminado!"
            ]);
            exit;
        }

        // Respuesta por daño normal
        echo json_encode(["success" => true, "danio" => $danio]);
        exit;
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Servidor: ' . $e->getMessage()]);
    exit;
}
