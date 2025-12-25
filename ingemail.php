<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';


require_once("db/conection.php");
$db = new Database;
$con = $db->conectar();
session_start();

if (isset($_POST['validaremail'])) {
    $elEmail = $_POST['email'];

    if (empty($_POST['email'])) {
        echo '<script>alert ("DATOS INCORRECTOS");</script>';
        die();
    }

    $Cemail = $con->prepare(query: "SELECT user_email FROM user WHERE user_email = '$elEmail'");
    $Cemail->execute();

    $Cenviar = $Cemail->fetchColumn();

    $user = $con->prepare(query: "SELECT * FROM user WHERE user_email = '$elEmail'");
    $user->execute();

    $usuario = $user->fetch(mode: PDO::FETCH_ASSOC);

    if ($usuario) {
        $numero_aleatorio = rand(min: 1000, max: 9999);

        session_start();

        $_SESSION['user'] = $usuario['id_user'];
        $_SESSION['code'] = $numero_aleatorio;
    }

    if ($Cenviar) {
        $mail = new PHPMailer(exceptions: true);
        try {
            $mail->isSMTP();
            $mail->Host        = 'smtp.gmail.com';
            $mail->SMTPAuth    = true;
            $mail->Username    = 'pruebasemail454@gmail.com';
            $mail->Password    = 'flyi zgkc zuxu bhkj';
            $mail->Port        = 587;

            $mail->setFrom('pruebasemail454@gmail.com', 'ACEPTAR USUARIO');
            $mail->addAddress(address: $Cenviar);


            $mail->isHTML(isHtml: true);
            $mail->Subject = 'CAMBIAR PASSWORD';
            $mail->Body = 'Su codigo para restablecer contraseña es el siguiente: ' . $_SESSION['code'];
            $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

            $mail->send();
            header(header: "location: verify_code.php");
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "<script>alert('correo no encontrado')</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña</title>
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

        .recovery-container {
            background: rgba(0, 0, 0, 0.8);
            border: 2px solid #00BFFF;
            border-radius: 15px;
            padding: 40px;
            width: 380px;
            text-align: center;
            box-shadow: 0 0 25px #00BFFF;
        }

        .recovery-container h2 {
            color: #FFD600;
            font-size: 26px;
            margin-bottom: 25px;
            text-shadow: 0 0 8px #000;
        }

        .recovery-container input {
            width: 90%;
            padding: 12px;
            margin: 12px 0;
            border: none;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-size: 16px;
            text-align: center;
            outline: none;
            transition: 0.3s;
        }

        .recovery-container input:focus {
            border: 2px solid #00BFFF;
            background-color: rgba(255, 255, 255, 0.25);
        }

        .recovery-container button {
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
        }

        .recovery-container button:hover {
            background-color: #FFD600;
            color: #000;
            box-shadow: 0 0 15px #00BFFF;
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

    <div class="recovery-container">
        <h2>Recuperar Contraseña</h2>

        <form  method="POST">
            <input type="email" name="email" placeholder="Correo electrónico" required>
            <button type="submit" name="validaremail">Enviar</button>
        </form>

        <a href="index.html" class="back-link">⬅ Volver al inicio</a>
    </div>

</body>
</html>
