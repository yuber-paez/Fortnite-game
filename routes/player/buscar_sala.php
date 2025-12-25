<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();

$id_user = $_SESSION['id_user'];
$sql = $con->prepare(query: "SELECT * FROM user
                INNER JOIN estado ON user.id_estado = estado.id_estado
                INNER JOIN rol ON user.id_rol = rol.id_rol
                INNER JOIN rango ON user.id_rango = rango.id_rango
                INNER JOIN avatar ON user.id_avatar = avatar.id_avatar
WHERE user.id_user = '$id_user'");

$sql->execute();
$fila = $sql->fetch();
?>

<?php
if (isset($_POST['btnclose'])) {
    date_default_timezone_set('America/Bogota');
    $date = date("Y-m-d H:i:s");
    $update = $con->prepare(query: "UPDATE user SET user_ultimo = '$date' WHERE id_user = $id_user");
    $update->execute();
    session_destroy();
    header('location: ../../index.html');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lobby - Fortnite Style</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fuente estilo Fortnite -->
    <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap" rel="stylesheet">

    <style>
        /* ======== Fondo tipo lobby ======== */
        .background-image {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("../../resources/img/lobby.jpg");
            background-size: cover;
            background-position: center;
            z-index: -2;
            filter: brightness(0.6);
        }

        /* ======== Animación personaje ======== */
        @keyframes idleMotion {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .character-container {
            position: absolute;
            bottom: 20%;
            right: 40%;
            text-align: center;
            z-index: -1;
            pointer-events: none;
        }

        .character-image {
            width: 280px;
            height: auto;
            animation: idleMotion 4s ease-in-out infinite;
        }

        /* ======== Nombre y rol ======== */
        .player-info {
            margin-bottom: 10px;
            text-align: center;
        }

        .player-name {
            font-size: 28px;
            color: #FFD600;
            text-shadow: 0 0 10px #00BFFF;
        }

        .player-role {
            font-size: 20px;
            color: #ffffff;
            text-shadow: 0 0 5px #00BFFF;
        }

        /* ======== Avatar ======== */
        .avatar {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid #00BFFF;
            box-shadow: 0 0 10px #00BFFF;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar:hover {
            transform: scale(1.08);
            box-shadow: 0 0 15px #FFD600;
        }

        /* ======== Botón Cerrar Sesión ======== */
        .logout-btn {
            background-color: #FFD600;
            border: none;
            color: #2E0249;
            font-family: 'Luckiest Guy', cursive;
            padding: 10px 18px;
            border-radius: 8px;
            margin-right: 15px;
            box-shadow: 0 0 10px #00BFFF;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background-color: #00BFFF;
            color: #fff;
            box-shadow: 0 0 15px #FFD600;
            transform: scale(1.05);
        }

        body {
            margin: 0;
            font-family: 'Luckiest Guy', sans-serif;
            color: #fff;
            overflow-x: hidden;
        }

        /* ======== Navbar ======== */
        .navbar {
            background: transparent !important;
        }

        .nav-link {
            color: #ffffff !important;
            font-size: 18px;
            margin-right: 15px;
            padding: 5px 12px;
            transition: 0.3s;
        }

        .nav-link.active {
            background-color: #ffffff;
            color: #2E0249 !important;
            border-radius: 6px;
        }

        /* ===== Contenedor de todas las salas ===== */
        .rooms-container {
            display: flex;
            flex-wrap: wrap;
            /* Permite que salten a la siguiente fila */
            justify-content: center;
            gap: 25px;
            padding: 30px;
        }

        /* ===== Carta individual de sala ===== */
        .room-card {
            background-color: rgba(30, 30, 30, 0.9);
            border-radius: 20px;
            padding: 20px;
            width: 260px;
            text-align: center;
            box-shadow: 0 0 20px rgba(0, 191, 255, 0.6);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .room-card:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px #00bfff;
        }

        /* ===== Imagen de la sala ===== */
        .room-image {
            width: 100%;
            height: 160px;
            border-radius: 15px;
            object-fit: cover;
            margin-bottom: 15px;
        }

        /* ===== Nombre y estado ===== */
        .room-name {
            font-size: 1.2rem;
            font-weight: bold;
            color: #ffd700;
            margin-bottom: 10px;
        }

        .room-status {
            font-size: 0.95rem;
            margin-bottom: 10px;
        }

        .room-status span {
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 8px;
        }

        .status-activa span {
            background-color: #00ff7f;
            color: #000;
        }

        .status-esperando span {
            background-color: #ffd700;
            color: #000;
        }

        .status-llena span {
            background-color: #ff3b3b;
            color: #fff;
        }

        /* ===== Información de jugadores ===== */
        .player-info {
            background-color: rgba(0, 191, 255, 0.15);
            border-radius: 10px;
            padding: 8px;
            margin-bottom: 12px;
            box-shadow: inset 0 0 8px #00bfff;
            font-size: 0.95rem;
        }

        .player-info span {
            font-weight: bold;
            color: #00bfff;
        }

        /* ===== Botón Unirse ===== */
        .join-btn {
            background-color: #00bfff;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.95rem;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 0 15px #00bfff;
            font-weight: 600;
        }

        .join-btn:hover {
            background-color: #ffd700;
            color: #000;
            box-shadow: 0 0 20px #ffd700;
        }
    </style>
</head>

<body>

    <div class="background-image"></div>

    <!-- 🔹 Navbar -->
    <nav class="navbar navbar-expand-lg px-4">
        <div class="container-fluid">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">INICIO</a></li>
                <li class="nav-item"><a class="nav-link" href="personajes.php">PERSONAJES</a></li>
                <li class="nav-item"><a class="nav-link" href="armas.php">ARMAS</a></li>

            </ul>

            <div class="d-flex justify-content-end align-items-center">
                <form method="post" class="me-2">
                    <button type="submit" name="btnclose" class="logout-btn">Cerrar sesión</button>
                </form>
                <div class="avatar">
                    <img src="<?php echo $fila['avatar']; ?>" alt="Avatar del jugador">
                </div>
            </div>
        </div>
    </nav>
    <div style="text-align:center; margin-top: 20px;">
        <form method="GET">
            <select name="modo" onchange="this.form.submit()" style="padding:8px; border-radius:8px;">
                <option value="">Todos los modos</option>
                <option value="SEM" <?php if (isset($_GET['modo']) && $_GET['modo'] == 'SEM') echo 'selected'; ?>>SEM</option>
                <option value="BR" <?php if (isset($_GET['modo']) && $_GET['modo'] == 'BR') echo 'selected'; ?>>BR</option>
            </select>
        </form>
    </div>

    <?php

    $modoFiltro = "";
    if (isset($_GET['modo']) && $_GET['modo'] != "") {
        $modoSeleccionado = $_GET['modo'];
        $modoFiltro = " AND modos.modo_name = '$modoSeleccionado' ";
    }

    $id_rango_jugador = $fila['id_rango'];

    $consul = $con->prepare("
    SELECT salaa.*, modos.*, estado.*, COUNT(detalle.id_player) AS jugadores_en_sala 
    FROM salaa 
    INNER JOIN modos ON salaa.id_modo = modos.id_modos 
    INNER JOIN estado ON salaa.id_estado = estado.id_estado 
    LEFT JOIN detalle ON salaa.id_sala = detalle.id_sala AND detalle.id_estado = 1
    WHERE salaa.id_rango = $id_rango_jugador
    $modoFiltro
    GROUP BY salaa.id_sala
");
    $consul->execute();
    $datos = $consul->fetchAll(PDO::FETCH_ASSOC);



    ?>

    <div class="rooms-container">
        <?php
        if ($datos) {
            foreach ($datos as $resul) {
        ?>
                <div class="room-card">
                    <img src="<?php echo $resul['modo_img'] ?>" alt="Modo de Sala" class="room-image">
                    <div class="room-name">Sala: <?php echo $resul['modo_name'] ?></div>
                    <div class="room-status status-activa">Estado: <span><?php echo $resul['estado_name'] ?></span></div>
                    <div class="player-info">Jugadores: <span><?php echo $resul['jugadores_en_sala'] ?></span> / <span><?php echo $resul['sala_cant_max'] ?></span></div>

                    <?php if ($resul['estado_name'] != 'EN JUEGO' && $resul['estado_name'] != 'INACTIVO') {
                    ?>
                        <form action="preguntas.php" method="GET">
                            <button type="submit" class="join-btn">Unirse</button>
                            <input type="hidden" name="id_sala" value="<?php echo $resul['id_sala']; ?>">
                        </form>
                    <?php } else { ?>
                        <button class="join-btn" disabled>Sala en juego</button>
                    <?php } ?>
                </div>
        <?php }
        } ?>
    </div>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const currentLocation = window.location.pathname.split("/").pop() || "index.php";
        const menuItems = document.querySelectorAll(".nav-link");
        menuItems.forEach(item => {
            if (item.getAttribute("href") === currentLocation) {
                item.classList.add("active");
            } else {
                item.classList.remove("active");
            }
        });
    </script>

</body>

</html>