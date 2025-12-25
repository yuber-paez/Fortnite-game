<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();

$id_user = $_SESSION['id_user'];
$sql = $con->prepare(query: "SELECT * FROM user 
INNER JOIN rol ON 
user.id_rol = rol.id_rol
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
            bottom: 8%;
            right: 38%;
            text-align: center;
            z-index: 0;
            pointer-events: none;
        }

        .character-image {
            width: 320px;
            height: auto;
            animation: idleMotion 4s ease-in-out infinite;
            filter: drop-shadow(0 0 15px #00BFFF);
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

        /* ======== Formulario Crear Arma ======== */
        .form-container {
            max-width: 600px;
            background-color: rgba(0, 0, 0, 0.7);
            margin: 10px auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 20px #00BFFF;
        }

        .form-container h2 {
            text-align: center;
            color: #FFD600;
            text-shadow: 0 0 10px #00BFFF;
            margin-bottom: 25px;
        }

        .form-label {
            color: #FFD600;
        }

        .form-control {
            background-color: #2E0249;
            color: #fff;
            border: 2px solid #00BFFF;
            border-radius: 8px;
        }

        .form-control:focus {
            background-color: #2E0249;
            color: #fff;
            box-shadow: 0 0 10px #FFD600;
            border-color: #FFD600;
        }

        .btn-create {
            width: 100%;
            background-color: #FFD600;
            border: none;
            color: #2E0249;
            font-size: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px #00BFFF;
            transition: 0.3s;
        }

        .btn-create:hover {
            background-color: #00BFFF;
            color: #fff;
            transform: scale(1.05);
            box-shadow: 0 0 15px #FFD600;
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
            </ul>

            <!-- 🔹 Botón Cerrar Sesión + Avatar -->
            <div class="d-flex justify-content-end align-items-center">
                <form method="post" class="me-2">
                    <button type="submit" name="btnclose" class="logout-btn">Cerrar sesión</button>
                </form>
                <div class="avatar">
                    <img src="../../uploads/68daf780a7ecc_1.png" alt="Avatar del jugador">
                </div>
            </div>
        </div>
    </nav>

    <!-- 🔹 Formulario para crear arma -->
    <div class="form-container">
        <h2>Crear Nueva Pregunta</h2>
        <form method="POST" enctype="multipart/form-data" id="registroArma">
            <div class="mb-3">
                <label for="nombre" class="form-label">Pregunta</label>
                <input type="text" id="nombre" name="nombre" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="nombre" class="form-label">Respuesta A</label>
                <input type="text" class="form-control" required>
                <input type="hidden" id="rta_a" name="rta_a" value="1">
            </div>

            <div class="mb-3">
                <label for="nombre" class="form-label">Respuesta B</label>
                <input type="text" class="form-control" required>
                <input type="hidden" id="rta_b" name="rta_b" value="2">
            </div>

            <div class="mb-3">
                <label for="nombre" class="form-label">Respuesta C</label>
                <input type="text" class="form-control" required>
                <input type="hidden" id="rta_c" name="rta_c" value="3">
            </div>

            <div class="mb-3">
                <label for="nombre" class="form-label">Respuesta D</label>
                <input type="text" class="form-control" required>
                <input type="hidden" id="rta_d" name="rta_d" value="4">
            </div>

            <div class="mb-3">
                <label for="rta_correcta" class="form-label">Respuesta Correcta</label>
                <select id="rta_correcta" name="rta_correcta" class="form-control" required>
                    <option value="1">A</option>
                    <option value="2">B</option>
                    <option value="3">C</option>
                    <option value="4">D</option>
                </select>
            </div>


            <button type="submit" class="btn-create" name="crear">Crear Modo</button>
        </form>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const form = document.getElementById("registroArma");

        form.addEventListener("submit", async function(event) {
            event.preventDefault();

            const formData = new FormData();
            formData.append("nombre", document.getElementById("nombre").value);
            formData.append("rta_a", document.getElementById("rta_a").value);
            formData.append("rta_b", document.getElementById("rta_b").value);
            formData.append("rta_c", document.getElementById("rta_c").value);
            formData.append("rta_d", document.getElementById("rta_d").value);
            formData.append("rta_correcta", document.getElementById("rta_correcta").value);

            try {
                const response = await fetch("guardar_pregunta.php", {
                    method: "POST",
                    body: formData,
                });

                const result = await response.json();

                if (result.message) {
                    alert(result.message);
                    limpiarFormulario();
                } else if (result.error) {
                    alert(result.error);
                }
            } catch (error) {
                console.error(error);
                alert("Error al conectar con el servidor.");
            }

            function limpiarFormulario() {
                document.getElementById("nombre").value = "";
                document.getElementById("rta_a").value = "";
                document.getElementById("rta_b").value = "";
                document.getElementById("rta_c").value = "";
                document.getElementById("rta_d").value = "";
                document.getElementById("rta_correcta").value = "";

            }
        });
    </script>

</body>

</html>