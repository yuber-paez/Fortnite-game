<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

session_start();
require_once("db/conection.php");
$db = new Database();
$con = $db->conectar();
?>

<?php

date_default_timezone_set('America/Bogota');
if (isset($_POST['registro'])) {
    $name        = $_POST['name'];
    $email       = $_POST['email'];
    $username    = $_POST['username'];
    $pass        = $_POST['password'];
    $date        = date("Y-m-d H:i:s");
    $id_avatar   = $_POST['id_avatar'];
    $numero_aleatorio = rand(min: 1000, max: 9999);


    $sql = $con->prepare(query: "SELECT * FROM user WHERE user_username = '$username'");
    $sql->execute();
    $fila = $sql->fetchAll(mode: PDO::FETCH_ASSOC);
    if ($fila) {
        echo '<script>alert ("USUARIO EXISTENTE");</script>';
    }
    $sql1 = $con->prepare(query: "SELECT * FROM user WHERE user_email = '$email'");
    $sql1->execute();
    $fila1 = $sql1->fetchAll(mode: PDO::FETCH_ASSOC);
    if ($fila1) {
        echo '<script>alert ("CORREO EXISTENTE");</script>';
    } elseif ($name == "" || $email == "" || $username == "" || $pass == "" || $id_avatar == "") {
        echo '<script>alert ("EXISTEN CAMPOS VACIOS");</script>';
    } else {
        $pass_cifrado = password_hash($pass, PASSWORD_DEFAULT, array("pass" => 12));
        $insertSQL = $con->prepare(query: "INSERT INTO user(user_name, user_email, user_username, user_password, user_ultimo, user_puntos, user_pin, id_estado, id_rol, id_rango, id_avatar)
        VALUES ('$name', '$email', '$username', '$pass_cifrado', '$date', '0', '$numero_aleatorio', '2', '2', '1', '$id_avatar')");
        $insertSQL->execute();
        


        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host        = 'smtp.gmail.com';
            $mail->SMTPAuth    = true;
            $mail->Username    = 'pruebasemail454@gmail.com';
            $mail->Password    = 'flyi zgkc zuxu bhkj';
            $mail->Port        = 587;

            $mail->setFrom('pruebasemail454@gmail.com', 'ACEPTAR USUARIO');
            $mail->addAddress($email);


            $mail->isHTML(true);
            $mail->Subject = 'CONFIRMAR CORREO ELECTRONICO FORTNITE';
            $mail->Body = 'Su codigo para confirmar el correo electronico es: ' . $numero_aleatorio .
                '';
            $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
            
            $mail->send();
            echo '<script>alert ("Confirma tu correo con el codgio que fue enviado a tu correo");</script>';
            header(header: "location: confirmar.php");
        } catch (Exception $e) {
            echo "Error al enviar correo {$mail->ErrorInfo}";
        }
    }
}



?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Fortnite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Burbank Big Condensed', sans-serif;
            background: #0e0e10;
            color: white;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-box {
            background: rgba(20, 20, 20, 0.9);
            padding: 30px;
            border-radius: 15px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 0 20px rgba(0, 191, 255, 0.6);
        }

        label {
            font-weight: bold;
            color: #FFD600;
        }

        .form-control {
            background: #1a1a1d;
            border: 1px solid #00BFFF;
            color: white;
        }

        .form-control:focus {
            background: #1a1a1d;
            color: white;
            border-color: #FFD600;
            box-shadow: 0 0 10px #FFD600;
        }

        .characters {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            gap: 10px;
        }

        .character-option {
            flex: 1;
            text-align: center;
        }

        .character-option input {
            display: none;
        }

        .character-option img {
            width: 100%;
            max-width: 120px;
            border-radius: 12px;
            border: 3px solid transparent;
            cursor: pointer;
            transition: 0.3s;
        }

        .character-option input:checked+img {
            border-color: #FFD600;
            box-shadow: 0px 0px 15px #FFD600;
        }

        .character-name {
            margin-top: 5px;
            font-size: 14px;
            color: #00BFFF;
        }

        .btn-custom {
            background: #00BFFF;
            border: none;
            font-weight: bold;
            width: 100%;
        }

        .btn-custom:hover {
            background: #FFD600;
            color: black;
        }

        .btn-back {
            background: transparent;
            border: 2px solid #00BFFF;
            color: white;
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            margin-top: 10px;
            font-weight: bold;
            text-align: center;
        }

        .btn-back:hover {
            border-color: #FFD600;
            color: #FFD600;
        }
    </style>
</head>

<body>
    <div class="register-box">
        <h2 class="text-center mb-4">Registro</h2>
        <form method="POST">
            <div class="mb-3">
                <label for="name">Nombre completo</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="email">Correo electrónico</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="username">Nombre de usuario</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="password">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <h5 class="mt-3">Selecciona tu personaje:</h5>
            <div class="characters">
                <label class="character-option">
                    <input type="radio" name="id_avatar" value="1" required>
                    <img src="uploads/68e5633e33ed2_1.png" alt="Jonesy">
                    <div class="character-name">Jonesy</div>
                </label>

                <label class="character-option">
                    <input type="radio" name="id_avatar" value="2">
                    <img src="uploads/68e56332865a1_2.png" alt="Recruit">
                    <div class="character-name">Recruit</div>
                </label>

                <label class="character-option">
                    <input type="radio" name="id_avatar" value="3">
                    <img src="uploads/68e5630a54ad5_3.png" alt="Blake">
                    <div class="character-name">Blake</div>
                </label>
            </div>

            <button type="submit" class="btn btn-custom mt-4" name="registro">Registrarme</button>
        </form>

        <!-- Botón volver al inicio -->
        <a href="index.html">
            <button type="button" class="btn-back">⬅ Volver al inicio</button>
        </a>
    </div>
</body>

</html>