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

        /* ======== Contenedor de Rango ======== */
        .rank-container {
            position: absolute;
            top: 90px;
            /* debajo del navbar */
            left: 25px;
            width: 250px;
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid #FFD600;
            border-radius: 15px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 0 15px #FFD600;
            backdrop-filter: blur(4px);
        }

        /* Título del rango */
        .rank-title {
            font-size: 20px;
            color: #FFD600;
            text-shadow: 0 0 10px #FFD600;
            margin-bottom: 10px;
        }

        /* Imagen del rango */
        .rank-image {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 10px;
            filter: drop-shadow(0 0 10px #FFD600);
        }

        /* Barra de progreso del rango */
        .rank-bar-container {
            width: 100%;
            height: 15px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 8px;
            border: 1px solid #FFD600;
        }

        .rank-bar {
            height: 100%;
            background: linear-gradient(90deg, #FFD600, #FFA500);
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        /* Texto de los puntos */
        .rank-points {
            font-size: 16px;
            color: #fff;
            text-shadow: 0 0 5px #FFD600;
            margin: 0;
        }

        /* ======== Botón Iniciar Partida (colores actualizados) ======== */
        .start-game-container {
            position: fixed;
            bottom: 40px;
            right: 50px;
            z-index: 10;
        }

        .start-game-btn {
            background: linear-gradient(90deg, #8A2BE2, #00BFFF);
            border: none;
            color: #ffffff;
            font-family: 'Luckiest Guy', cursive;
            font-size: 22px;
            padding: 14px 32px;
            border-radius: 15px;
            box-shadow: 0 0 25px #8A2BE2;
            transition: all 0.3s ease;
            cursor: pointer;
            letter-spacing: 1px;
            text-shadow: 0 0 5px #000;
        }

        /* Hover con efecto neón brillante */
        .start-game-btn:hover {
            background: linear-gradient(90deg, #00BFFF, #1E90FF);
            box-shadow: 0 0 35px #00BFFF, 0 0 60px #1E90FF;
            transform: scale(1.08);
        }

        /* Animación tipo "pulso" */
        @keyframes pulseGlow {
            0% {
                box-shadow: 0 0 15px #8A2BE2;
            }

            50% {
                box-shadow: 0 0 35px #00BFFF;
            }

            100% {
                box-shadow: 0 0 15px #8A2BE2;
            }
        }

        .start-game-btn {
            animation: pulseGlow 2s infinite ease-in-out;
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
    <?php
    // 🔹 Ejemplo de cómo calcular puntos (ajústalo según tus columnas reales)
    $puntos_actuales = $fila['user_puntos'];
    $puntos_necesarios = $fila['rango_puntos_max'];
    $porcentaje = ($puntos_actuales / $puntos_necesarios) * 100;
    if ($porcentaje > 100) $porcentaje = 100;
    ?>
    <?php
    $user_puntos = $fila['user_puntos'];

    $rango_sql = $con->prepare("SELECT * FROM rango 
    WHERE rango_puntos <= '$user_puntos' 
    AND (rango_puntos_max > '$user_puntos' OR rango_puntos_max = 0)
    LIMIT 1");
    $rango_sql->execute();
    $rango = $rango_sql->fetch(PDO::FETCH_ASSOC);

    if ($fila['id_rango'] != $rango['id_rango']) {
        $update = $con->prepare("UPDATE user SET id_rango = '{$rango['id_rango']}' WHERE id_user = '$id_user'");
        $update->execute();

        // 🔁 Recargar datos del nuevo rango
        $rango_sql = $con->prepare("SELECT * FROM rango WHERE id_rango = '{$rango['id_rango']}' LIMIT 1");
        $rango_sql->execute();
        $rango = $rango_sql->fetch(PDO::FETCH_ASSOC);
    }

    // 🔹 Calcular progreso dentro del rango actual
    $puntos_actuales = $user_puntos - $rango['rango_puntos'];
    $puntos_necesarios = ($rango['rango_puntos_max'] > 0) ? $rango['rango_puntos_max'] - $rango['rango_puntos'] : 0;
    $porcentaje = ($puntos_necesarios > 0) ? ($puntos_actuales / $puntos_necesarios) * 100 : 100;
    if ($porcentaje > 100) $porcentaje = 100;
    ?>

    <!-- 🔹 Contenedor del rango -->
    <div class="rank-container">
        <h3 class="rank-title">RANGO: <?php echo $rango['rango_name']; ?></h3>
        <img src="<?php echo $rango['rango_foto']; ?>" alt="Imagen del rango" class="rank-image">

        <div class="rank-bar-container">
            <div class="rank-bar" style="width: <?php echo $porcentaje; ?>%;"></div>
        </div>
        <p class="rank-points">
            <?php echo $puntos_actuales; ?> / <?php echo $puntos_necesarios; ?> PUNTOS
        </p>
    </div>




    <!-- 🔹 Personaje central -->
    <div class="character-container">
        <div class="player-info">
            <div class="player-name"><?php echo $fila['user_username']; ?></div>
            <div class="player-role"><?php echo $fila['rol_name']; ?></div>
        </div>
        <img src="<?php echo $fila['avatar']; ?>" alt="Personaje en lobby" class="character-image">
    </div>



    <div class="start-game-container">
        <a href="buscar_sala.php"><button class="start-game-btn">BUSCAR SALA</button></a>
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