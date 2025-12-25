<?php 
require_once("db/conection.php");
$db = new Database;
$con = $db->conectar();
    session_start();

if (isset($_POST['validarcode'])) {
    $codigo = $_POST['code'];

    if(empty($codigo)) {
        echo '<script>alert ("Archivos vacios");</script>';
        exit();
    }

    if ($codigo == $_SESSION['code']) {
        header(header:"location: change.php");
    } else {
        echo '<script>alert ("Codigo incorrrecto");</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Código</title>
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

        .confirm-container {
            background: rgba(0, 0, 0, 0.8);
            border: 2px solid #00BFFF;
            border-radius: 15px;
            padding: 40px;
            width: 400px;
            text-align: center;
            box-shadow: 0 0 25px #00BFFF;
        }

        .confirm-container h2 {
            color: #FFD600;
            font-size: 26px;
            margin-bottom: 20px;
            text-shadow: 0 0 8px #000;
        }

        .confirm-container p {
            font-size: 15px;
            color: #d9d9d9;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .confirm-container input {
            width: 85%;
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
            letter-spacing: 2px;
        }

        .confirm-container input:focus {
            border: 2px solid #00BFFF;
            background-color: rgba(255, 255, 255, 0.25);
        }

        .confirm-container button {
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
            margin-top: 10px;
        }

        .confirm-container button:hover {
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

    <div class="confirm-container">
        <h2>Verificación de Código</h2>
        <p>
            Hemos enviado un <strong>código de confirmación</strong> a tu correo electrónico registrado.  
            Por favor, ingrésalo a continuación para poder <strong>cambiar tu contraseña</strong>.
        </p>

        <form method="POST">
            <input type="text" name="code" placeholder="Ingrese su código" maxlength="6" required>
            <button type="submit" name="validarcode">Verificar</button>
        </form>

        <a href="ingemail.php" class="back-link">⬅ Volver</a>
    </div>

</body>
</html>
