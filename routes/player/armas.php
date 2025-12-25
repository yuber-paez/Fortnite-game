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
$id_rango = $fila['id_rango'];
?>

<?php
$punto = $con->prepare(query: "SELECT * FROM user WHERE id_user = $id_user");
$punto->execute();
$r = $punto->fetch(mode: PDO::FETCH_ASSOC);
$puntos_user = $r['user_puntos'];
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

        /* ======== Menú de armas ======== */
        .weapon-menu {
            margin-top: 120px;
            padding: 20px;
            text-align: center;
        }

        .weapon-filter {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .filter-link {
            background-color: #00BFFF;
            border: none;
            color: #fff;
            font-family: 'Luckiest Guy', cursive;
            padding: 10px 20px;
            border-radius: 8px;
            transition: 0.3s;
            box-shadow: 0 0 10px #FFD600;
            text-decoration: none;
        }

        .filter-link:hover,
        .filter-link.active {
            background-color: #FFD600;
            color: #000;
            box-shadow: 0 0 15px #00BFFF;
        }

        .weapon-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
        }

        .weapon-card {
            background-color: rgba(0, 0, 0, 0.7);
            border: 2px solid #00BFFF;
            border-radius: 15px;
            width: 260px;
            text-align: center;
            padding: 20px;
            box-shadow: 0 0 20px #00BFFF;
            transition: transform 0.3s ease;
        }

        .weapon-card:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px #FFD600;
        }

        .weapon-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .weapon-name {
            font-size: 22px;
            color: #FFD600;
            margin-bottom: 10px;
        }

        .weapon-info {
            font-size: 16px;
            color: #e0e0e0;
            text-shadow: 0 0 5px #000;
        }







        /* ======== Contenedor general ======== */
        .weapon-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            padding: 30px;
        }

        /* ======== Estilo base ======== */
        .weapon-card {
            position: relative;
            background-color: rgba(0, 0, 0, 0.7);
            border: 2px solid #00BFFF;
            border-radius: 15px;
            width: 260px;
            text-align: center;
            padding: 20px;
            box-shadow: 0 0 20px #00BFFF;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .weapon-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        /* ======== Activo (desbloqueado) ======== */
        .weapon-card.activo {
            filter: none;
            border-color: #00BFFF;
            box-shadow: 0 0 20px #00BFFF;
        }

        .weapon-card.activo:hover {
            transform: scale(1.05);
            box-shadow: 0 0 30px #FFD600;
        }

        /* ======== Inactivo (bloqueado) ======== */
        .weapon-card.inactivo {
            filter: grayscale(100%) brightness(0.4);
            pointer-events: none;
            border-color: #555;
            box-shadow: 0 0 15px #333;
        }

        /* 🔒 Overlay visual */
        .weapon-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(10, 10, 10, 0.8);
            color: #FFD600;
            font-size: 22px;
            font-weight: bold;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 15px;
            flex-direction: column;
            text-shadow: 0 0 10px #000;
        }

        /* Texto del overlay */
        .weapon-overlay span {
            font-size: 18px;
            color: #fff;
        }

        .weapon-overlay::before {
            content: "🔒";
            font-size: 40px;
            margin-bottom: 10px;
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
                <li class="nav-item"><a class="nav-link active" href="armas.php">ARMAS</a></li>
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

    <!-- 🔹 Menú de Armas -->
    <div class="weapon-menu">
        <div class="weapon-filter">
            <a href="?tipo=todos" class="filter-link">Todas</a>
            <a href="?tipo=rifle" class="filter-link">Rifles</a>
            <a href="?tipo=subfusil" class="filter-link">Subfusiles</a>
            <a href="?tipo=escopeta" class="filter-link">Escopetas</a>
            <a href="?tipo=otro" class="filter-link">Otros</a>

        </div>

        <?php
        // tipo desde URL
        $tipo = $_GET['tipo'] ?? 'todos';

        // Traemos todas las armas del tipo seleccionado (sin filtrar por rango)
        $sql = "SELECT a.*, t.tip_arma_name
        FROM armas a
        INNER JOIN tipo_arma t ON a.arma_id_tip_arma = t.id_tip_arma";

        if ($tipo !== 'todos') {
            $sql .= " WHERE LOWER(t.tip_arma_name) = LOWER(:tipo)";
        }

        $consul = $con->prepare($sql);

        if ($tipo !== 'todos') {
            $consul->bindValue(':tipo', $tipo, PDO::PARAM_STR);
        }

        $consul->execute();
        $datos = $consul->fetchAll(PDO::FETCH_ASSOC);
        $rango_jugador = $fila['id_rango']; // asegurate que sea el id
        ?>

        <div class="weapon-grid">
            <?php
            foreach ($datos as $resul) {
                // Si el jugador no cumple el rango mínimo, bloqueamos
                $bloqueada = $rango_jugador < $resul['id_rango_minimo'];
                $clase = $bloqueada ? "weapon-card inactivo" : "weapon-card activo";
            ?>
                <div class="<?php echo $clase ?>">
                    <img src="<?php echo $resul['arma_foto'] ?>" alt="Arma">

                    <div class="weapon-name"><?php echo $resul['arma_name'] ?></div>

                    <div class="weapon-info">
                        💥 Cuerpo: <?php echo $resul['arma_dano_cuerpo'] ?><br>
                        🎯 Cabeza: <?php echo $resul['arma_dano_cabeza'] ?><br>
                        🔫 Balas: <?php echo $resul['arma_cant_balas'] ?>
                    </div>

                    <?php if ($bloqueada) { ?>
                        <div class="weapon-overlay">
                            🔒 BLOQUEADA
                            <span>Requiere rango: <?php echo $resul['id_rango_minimo']; ?></span>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>





    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Resalta el link activo según el archivo actual
        const currentPage = window.location.pathname.split("/").pop();
        document.querySelectorAll(".filter-link").forEach(link => {
            if (link.getAttribute("href") === currentPage) {
                link.classList.add("active");
            }
        });
    </script>

</body>

</html>