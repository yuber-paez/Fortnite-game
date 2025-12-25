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
if (isset($_POST['id_avatar'])) {
    $id_avatar = $_POST['id_avatar'];
    $update = $con->prepare(query: "UPDATE user SET id_avatar = $id_avatar WHERE id_user = $id_user");
    if ($update->execute()) {
        header("Location: index.php");
        exit();
    }
}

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

        /* ======== Contenedor de personajes ======== */
        .characters-section {
            margin-top: 120px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            padding: 40px;
        }

        .character-card {
            background-color: rgba(0, 0, 0, 0.7);
            border: 2px solid #00BFFF;
            border-radius: 15px;
            width: 280px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 0 20px #00BFFF;
            transition: transform 0.3s ease;
        }

        .character-card:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px #FFD600;
        }

        .character-card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .character-name {
            font-size: 24px;
            color: #FFD600;
            text-shadow: 0 0 10px #000;
            margin-bottom: 10px;
        }

        .character-description {
            font-size: 16px;
            color: #e0e0e0;
            margin-bottom: 15px;
            text-shadow: 0 0 6px #000;
        }

        .select-btn {
            background-color: #00BFFF;
            border: none;
            color: #fff;
            font-family: 'Luckiest Guy', cursive;
            padding: 8px 15px;
            border-radius: 8px;
            transition: 0.3s;
            box-shadow: 0 0 10px #FFD600;
        }

        .select-btn:hover {
            background-color: #FFD600;
            color: #000;
            box-shadow: 0 0 15px #00BFFF;
        }

        .characters-section {
            margin-top: 120px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 30px;
            padding: 40px;
        }

        .character-card {
            background-color: rgba(0, 0, 0, 0.7);
            border: 2px solid #00BFFF;
            border-radius: 15px;
            width: 280px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 0 20px #00BFFF;
            transition: transform 0.3s ease;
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
                    <img src="<?php echo $fila['avatar'] ?>" alt="Avatar del jugador">
                </div>
            </div>
        </div>
    </nav>





    <?php
    $consul = $con->prepare(query: "SELECT * FROM avatar");
    $consul->execute();
    $datos = $consul->fetchAll(mode: PDO::FETCH_ASSOC);
    ?>

    <div class="characters-section">
        <?php foreach ($datos as $resul) { ?>
            <div class="character-card">
                <img src="<?php echo $resul['avatar'] ?>" alt="<?php echo $resul['name_avatar'] ?>">
                <div class="character-name"><?php echo $resul['name_avatar'] ?></div>
                <div class="character-description">
                    Experto en combate cuerpo a cuerpo y sigilo.
                    Habilidad: aumenta su velocidad al recibir daño.
                </div>
                <form method="post">
                    <button class="select-btn" name="id_avatar" value="<?php echo $resul['id_avatar'] ?>">Seleccionar</button>

                </form>
            </div>
        <?php } ?>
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