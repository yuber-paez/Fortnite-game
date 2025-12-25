<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();

$id_user = $_SESSION['id_user'];
$sql = $con->prepare(query: "SELECT * FROM user 
INNER JOIN rol ON 
user.id_rol = rol.id_rol
INNER JOIN avatar ON 
user.id_avatar = avatar.id_avatar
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

        /* ======== Animación del personaje ======== */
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

        /* ======== Nombre y rol del jugador ======== */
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

        .table-container {
            background-color: rgba(0, 0, 0, 0.75);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 0 20px #00BFFF;
            margin: 80px auto;
            width: 90%;
        }

        .table-container h1 {
            color: #FFD600;
            text-shadow: 0 0 10px #00BFFF;
            text-align: center;
            margin-bottom: 40px;
            font-family: 'Luckiest Guy', cursive;
        }

        table {
            text-align: center;
            border-radius: 10px;
            overflow: hidden;
            width: 100%;
        }

        thead {
            background-color: #00BFFF;
            color: #fff;
            font-size: 20px;
        }

        tbody tr {
            background-color: rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            background-color: rgba(0, 191, 255, 0.3);
            transform: scale(1.02);
        }

        td {
            vertical-align: middle;
            color: #fff;
            font-size: 18px;
            font-family: 'Luckiest Guy', cursive;
        }

        .arma-img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            border-radius: 10px;
            box-shadow: 0 0 10px #FFD600;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .btn-action {
            border: none;
            border-radius: 8px;
            padding: 8px 14px;
            margin: 3px;
            font-size: 16px;
            font-family: 'Luckiest Guy', cursive;
            transition: 0.3s;
            box-shadow: 0 0 10px #00BFFF;
        }

        .btn-edit {
            background-color: #00BFFF;
            color: #fff;
        }

        .btn-edit:hover {
            background-color: #0099cc;
            transform: scale(1.05);
            box-shadow: 0 0 15px #FFD600;
        }

        .btn-delete {
            background-color: #ff4747;
            color: #fff;
        }

        .btn-delete:hover {
            background-color: #cc0000;
            transform: scale(1.05);
            box-shadow: 0 0 15px #FFD600;
        }

        .btn-agregar {
            display: inline-block;
            background-color: #FFD600;
            color: #2E0249;
            font-family: 'Luckiest Guy', cursive;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            box-shadow: 0 0 10px #00BFFF;
            transition: all 0.3s ease;
        }

        .btn-agregar:hover {
            background-color: #00BFFF;
            color: #fff;
            box-shadow: 0 0 15px #FFD600;
            transform: scale(1.05);
        }
    </style>
</head>

<body>

    <!-- 🔹 Fondo del lobby -->
    <div class="background-image"></div>




    <!-- 🔹 Navbar -->
    <nav class="navbar navbar-expand-lg px-4">
        <div class="container-fluid">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">INICIO</a></li>
                <li class="nav-item"><a class="nav-link" href="armas.php">ARMAS</a></li>
                <li class="nav-item"><a class="nav-link" href="personajes.php">PERSONAJES</a></li>
                <li class="nav-item"><a class="nav-link" href="modos.php">MODOS</a></li>
                <li class="nav-item"><a class="nav-link" href="rango.php">RANGO</a></li>
                <li class="nav-item"><a class="nav-link" href="estadisticas.php">ESTADISTICAS</a></li>
                <li class="nav-item"><a class="nav-link" href="roles.php">ROL</a></li>
                <li class="nav-item"><a class="nav-link" href="tiparma.php">TIPO ARMA</a></li>
                <li class="nav-item"><a class="nav-link" href="usuarios.php">USUARIOS</a></li>
            </ul>

            <!-- 🔹 Botón Cerrar Sesión + Avatar -->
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
    <!-- 🔹 Tabla de Armas -->
    <div class="table-container">
        <h1>ARMAS DISPONIBLES</h1>

        <table class="table table-borderless align-middle">
            <thead>
                <tr>
                    <th>ID Arma</th>
                    <th>Nombre</th>
                    <th>Daño Cabeza</th>
                    <th>Daño Cuerpo</th>
                    <th>Foto</th>
                    <th>Balas</th>
                    <th>Tipo</th>
                    <th>Acciones</th>
                </tr>
                <?php
                $sql1 = $con->prepare(query: "SELECT * FROM armas 
            INNER JOIN tipo_arma ON 
            armas.arma_id_tip_arma = tipo_arma.id_tip_arma");
                $sql1->execute();
                $resultado = $sql1->fetchAll(mode: PDO::FETCH_ASSOC);

                foreach ($resultado as $resul) {


                ?>
            </thead>
            <tbody>
                <!-- 🔹 Aquí irán tus registros con PHP -->
                <tr>
                    <td><?php echo $resul['id_arma'] ?></td>
                    <td><?php echo $resul['arma_name'] ?></td>
                    <td><?php echo $resul['arma_dano_cabeza'] ?></td>
                    <td><?php echo $resul['arma_dano_cuerpo'] ?></td>
                    <td><img src="<?php echo $resul['arma_foto'] ?>" alt="Arma" class="arma-img"></td>
                    <td><?php echo $resul['arma_cant_balas'] ?></td>
                    <td><?php echo $resul['tip_arma_name'] ?></td>
                    <td>
                        <a href="" class="btn-action btn-edit">Editar</a>
                        <a href="" class="btn-action btn-delete"
                            onclick="">Eliminar</a>

                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
        <div class="d-flex justify-content-end mb-4">
            <a href="crear_arma.php" class="btn-agregar">➕ Agregar nueva arma</a>
        </div>
    </div>



    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // 🔹 Resalta la página actual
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