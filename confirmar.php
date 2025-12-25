<?php 
session_start();
require_once("db/conection.php");
$db = new Database();
$con = $db->conectar();


if(isset($_POST['verificar'])) {
    $username = $_POST['username'];
    $codigo = $_POST['codigo'];

    $sql = $con->prepare(query:"SELECT * FROM user WHERE user_username = '$username' AND user_pin = $codigo;");
    $sql->execute();
    $consul = $sql->fetch(mode: PDO::FETCH_ASSOC);

    if ($consul) {
      $sql1 = $con->prepare(query:"UPDATE user SET id_estado = 1 WHERE user_username = '$username'");
      $sql1->execute();
      if ($sql1->execute()) {
        echo '<script>alert ("SU CUENTA FUE ACTIVADA CORRECTAMENTE");</script>';
        header("Location: iniciar.php");
        exit();
      }
      else {
        echo '<script>alert ("NO FUE POSIBLE ACTIVAR SU CUENTA");</script>';
        header("Location: index.html");
        exit();
      }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmar correo - Fortnite</title>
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

    .confirm-box {
      background: rgba(20, 20, 20, 0.9);
      padding: 30px;
      border-radius: 15px;
      width: 100%;
      max-width: 420px;
      text-align: center;
      box-shadow: 0 0 20px rgba(0, 191, 255, 0.6);
    }

    h2 {
      color: #FFD600;
      margin-bottom: 15px;
    }

    p {
      color: #ccc;
      font-size: 15px;
      margin-bottom: 25px;
    }

    label {
      font-weight: bold;
      color: #FFD600;
    }

    .form-control {
      background: #1a1a1d;
      border: 1px solid #00BFFF;
      color: white;
      text-align: center;
      font-size: 20px;
      letter-spacing: 2px;
      border-radius: 10px;
    }

    .form-control:focus {
      background: #1a1a1d;
      color: white;
      border-color: #FFD600;
      box-shadow: 0 0 10px #FFD600;
    }

    .btn-custom {
      background: #00BFFF;
      border: none;
      font-weight: bold;
      width: 100%;
      margin-top: 15px;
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
      text-decoration: none;
      display: inline-block;
    }

    .btn-back:hover {
      border-color: #FFD600;
      color: #FFD600;
    }
  </style>
</head>
<body>

  <div class="confirm-box">
    <h2>Confirmar correo</h2>
    <p>Hemos enviado un código de verificación a tu correo electrónico.  
    Por favor, ingresa tu nombre de usuario y el código recibido.</p>

    <form method="POST">
      <div class="mb-3">
        <label for="username" class="form-label">Nombre de usuario</label>
        <input type="text" class="form-control" name="username" required placeholder="Tu usuario">
      </div>

      <div class="mb-3">
        <label for="codigo" class="form-label">Código de verificación</label>
        <input type="text" class="form-control" name="codigo" maxlength="6" required placeholder="------">
      </div>

      <button type="submit" class="btn btn-custom" name="verificar">Verificar código</button>
    </form>

    <a href="index.html" class="btn-back">⬅ Volver al inicio</a>
  </div>

</body>
</html>
