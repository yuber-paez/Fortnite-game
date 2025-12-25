<?php
session_start();
require_once("db/conection.php");
$db = new Database;
$con = $db->conectar();
$id_user = $_SESSION['user'];

if (isset($_POST['cambio'])) {
    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];

    if ($pass1 == $pass2) {
        $pass_cifrado = password_hash($pass1, PASSWORD_DEFAULT, array("pass" => 12));
        $sql = $con->prepare(query: "UPDATE user SET user_password = '$pass_cifrado'
        WHERE id_user = $id_user");
        $sql->execute();
        if ($sql->execute()) {
            echo '<script>alert ("CONTRASEÑA ACTUALIZADA CORRECTAMENTE");</script>';
            header(header: "location: destruir_contra.php");
        } else {
            echo '<script>alert ("NO FUE POSIBLE CAMBIAR LA CLAVE");</script>';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña</title>
    <style>
        body {
            background: linear-gradient(135deg, #0a0a0a, #1c1c1c);
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #fff;
        }

        .password-container {
            background: rgba(0, 0, 0, 0.85);
            border: 2px solid #00BFFF;
            border-radius: 15px;
            padding: 40px;
            width: 420px;
            text-align: center;
            box-shadow: 0 0 25px #00BFFF;
        }

        .password-container h2 {
            color: #FFD600;
            font-size: 26px;
            margin-bottom: 15px;
            text-shadow: 0 0 8px #000;
        }

        .password-container p {
            font-size: 15px;
            color: #d9d9d9;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .password-container input {
            width: 85%;
            padding: 12px;
            margin: 12px 0;
            border: none;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }

        .password-container input:focus {
            border: 2px solid #00BFFF;
            background-color: rgba(255, 255, 255, 0.25);
        }

        .password-container button {
            background-color: #00BFFF;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px 30px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 0 10px #FFD600;
            font-family: 'Luckiest Guy', cursive;
            margin-top: 15px;
        }

        .password-container button:hover {
            background-color: #FFD600;
            color: #000;
            box-shadow: 0 0 15px #00BFFF;
        }

        .error-message {
            color: #FF4C4C;
            font-size: 14px;
            margin-top: 10px;
        }

        .success-message {
            color: #00FF88;
            font-size: 14px;
            margin-top: 10px;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            color: #FFD600;
            text-decoration: none;
            transition: 0.3s;
        }

        .back-link:hover {
            color: #00BFFF;
        }
    </style>
</head>

<body>

    <div class="password-container">
        <h2>Cambiar Contraseña</h2>
        <p>Por favor, ingresa tu nueva contraseña y confírmala para completar el proceso.</p>

        <form method="POST">
            <input type="password" name="pass1" placeholder="Nueva contraseña" required>
            <input type="password" name="pass2" placeholder="Confirmar contraseña" required>

            <button type="submit" name="cambio">Actualizar Contraseña</button>
            <div id="mensaje" class="error-message"></div>
        </form>

        <a href="index.html" class="back-link">⬅ Volver</a>
    </div>

</body>

</html>