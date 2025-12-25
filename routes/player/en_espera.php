<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();

$id_sala = $_GET['id_sala'];
$id_partida = $_GET['id_partida'];
$id_user = $_SESSION['id_user'];

// Consulta jugadores menos yo
$sql = "SELECT 
    *
    FROM detalle d
    INNER JOIN user u ON d.id_player = u.id_user
    INNER JOIN rango r ON u.id_rango = r.id_rango
    INNER JOIN avatar a ON u.id_avatar = a.id_avatar
    INNER JOIN estado e ON d.id_estado = e.id_estado
    WHERE d.id_sala = :id_sala
    AND u.id_user != :id_user";
$stmt = $con->prepare($sql);
$stmt->bindParam(':id_sala', $id_sala, PDO::PARAM_INT);
$stmt->bindParam(':id_user', $id_user, PDO::PARAM_INT);
$stmt->execute();
$jugadores = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Estado del usuario actual
$estado = $con->prepare("SELECT id_estado FROM detalle WHERE id_player = ?");
$estado->execute([$id_user]);
$miEstado = $estado->fetch(PDO::FETCH_ASSOC)['id_estado'];

// Si el usuario presiona listo/cancelar
if (isset($_POST['accion'])) {

    if ($_POST['accion'] == 1) {
        $sql = $con->prepare("UPDATE detalle SET id_estado = 5 WHERE id_player = ?");
        $sql->execute([$id_user]);
    } else {
        $sql = $con->prepare("UPDATE detalle SET id_estado = 4 WHERE id_player = ?");
        $sql->execute([$id_user]);
    }

    // total jugadores
    $total = $con->prepare("SELECT COUNT(*) AS total FROM detalle WHERE id_sala = ?");
    $total->execute([$id_sala]);
    $totalPlayers = $total->fetch(PDO::FETCH_ASSOC)['total'];

    // jugadores listos
    $listos = $con->prepare("SELECT COUNT(*) AS listos FROM detalle WHERE id_sala = ? AND id_estado = 5");
    $listos->execute([$id_sala]);
    $listosPlayers = $listos->fetch(PDO::FETCH_ASSOC)['listos'];

    if ($listosPlayers == $totalPlayers && $totalPlayers > 1) {
        header("Location: iniciar_partida.php?id_sala=$id_sala&id_partida=$id_partida");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Botón Iniciar Partida</title>
    <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap" rel="stylesheet">
</head>

<body>

    <style>
        /* ===== Estilos iguales a los que ya tenías ===== */
        body {
            margin: 0;
            font-family: 'Luckiest Guy', cursive;
            color: #fff;
            background-image: url("../../resources/img/lobby.jpg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.55);
            backdrop-filter: blur(4px);
            z-index: -1;
        }

        h2 {
            font-size: 36px;
            color: #FFD600;
            text-shadow: 0 0 15px #00BFFF;
            margin-top: 40px;
        }

        .enemy-container {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
            justify-content: center;
            width: 90%;
            margin-top: 20px;
        }

        .enemy-card {
            background: rgba(0, 0, 0, 0.65);
            border: 3px solid #00BFFF;
            border-radius: 18px;
            width: 255px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 0 25px #00BFFF;
            transition: 0.3s;
        }

        .enemy-card:hover {
            transform: scale(1.06);
            box-shadow: 0 0 30px #FFD600;
        }

        .enemy-avatar {
            width: 100%;
            height: 220px;
            border-radius: 12px;
            overflow: hidden;
            border: 3px solid #FFD600;
            margin-bottom: 12px;
        }

        .enemy-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .enemy-status {
            padding: 8px;
            border-radius: 8px;
        }

        .ready {
            background: #00FF5E;
            color: #000;
        }

        .not-ready {
            background: #FD1A1A;
        }

        /* Botón */
        #gameBtn {
            margin-top: 40px;
            background: linear-gradient(90deg, #8A2BE2, #00BFFF);
            border: none;
            color: #ffffff;
            font-size: 25px;
            padding: 16px 40px;
            border-radius: 18px;
            cursor: pointer;
        }
    </style>

    <h2>Espera a que todos los jugadores estén listos para iniciar...</h2>

    <div class="enemy-container">
        <?php foreach ($jugadores as $row) { ?>

            <div class="enemy-card">
                <div class="enemy-avatar">
                    <img src="<?php echo $row['avatar']; ?>" alt="avatar">
                </div>

                <h3><?php echo $row['user_username']; ?></h3>

                <p>
                    <strong>Puntos:</strong> <?php echo $row['user_puntos']; ?><br>
                    <strong>Rango:</strong> <?php echo $row['rango_name']; ?>
                </p>

                <div class="enemy-status <?php echo ($row['id_estado'] == 5 ? "ready" : "not-ready"); ?>">
                    <?php echo $row['estado_name']; ?>
                </div>
            </div>

        <?php } ?>
    </div>

    <form id="gameForm" method="post">
        <input type="hidden" id="accion" name="accion" value="0">
        <button type="button" id="gameBtn"><?php echo ($miEstado == 5 ? "Cancelar" : "Listo"); ?></button>
    </form>

    <p id="status">Dale listo para iniciar partida</p>

    <script>
        const gameBtn = document.getElementById('gameBtn');
        const status = document.getElementById('status');
        const accion = document.getElementById('accion');
        let listo = false;
        setInterval(() => {
            location.reload();
        }, 2000);
        gameBtn.addEventListener('click', () => {
            if (!listo) {
                accion.value = 1;
                gameBtn.textContent = 'Cancelar';
                status.textContent = '¡Listo para jugar!';
                status.style.color = 'blue';
                listo = true;
            } else {
                accion.value = 0;
                gameBtn.textContent = 'Listo';
                status.textContent = 'Dale listo para iniciar partida';
                status.style.color = 'green';
                listo = false;
            }
            document.getElementById('gameForm').submit();
        });
    </script>

</body>

</html>