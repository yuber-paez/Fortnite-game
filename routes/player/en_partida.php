<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();
$id_sala = $_GET['id_sala'];
$id_partida = $_GET['id_partida'];
$id_user = $_SESSION['id_user'];
$sql = $con->prepare(query: "SELECT * FROM user
                INNER JOIN estado ON user.id_estado = estado.id_estado
                INNER JOIN rol ON user.id_rol = rol.id_rol
                INNER JOIN rango ON user.id_rango = rango.id_rango
                INNER JOIN avatar ON user.id_avatar = avatar.id_avatar
                INNER JOIN detalle ON detalle.id_player = user.id_user
WHERE user.id_user = '$id_user'");
$sql->execute();
$fila = $sql->fetch(mode: PDO::FETCH_ASSOC);
$id_detalle = $fila['id_detalle'];

?>

<?php
$contar = $con->prepare(query: "SELECT COUNT(DISTINCT id_player) AS total FROM detalle WHERE id_sala = $id_sala");
$contar->execute();
$c = $contar->fetch(PDO::FETCH_ASSOC);
$total_jugadores = $c['total'];

$player = $con->prepare(query: "SELECT * FROM detalle d INNER JOIN user u ON d.id_player = u.id_user INNER JOIN avatar ON u.id_avatar = avatar.id_avatar INNER JOIN rango ON u.id_rango = rango.id_rango WHERE d.id_sala = $id_sala AND u.id_user != $id_user");
$player->execute();
$resultado_players = $player->fetchAll(mode: PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Espera de partida</title>

  <!-- ======== ESTILOS FORTNITE ======== -->
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap');

    body {
      margin: 0;
      font-family: 'Luckiest Guy', cursive;
      color: #fff;
      overflow: hidden;
    }

    .background-image {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url("../../resources/img/lobby.jpg");
      background-size: cover;
      background-position: center;
      filter: brightness(0.55);
      z-index: -1;
    }

    .waiting-container {
      width: 100%;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 60px;
    }

    .welcome-text {
      font-size: 32px;
      
      text-shadow: 0 0 10px #00BFFF, 0 0 20px #000;
      margin-bottom: 25px;
      text-align: center;
    }

    .form-card {
      background: rgba(0, 0, 0, 0.55);
      backdrop-filter: blur(8px);
      border: 2px solid #00BFFF;
      box-shadow: 0 0 30px #00BFFF;
      border-radius: 15px;
      padding: 35px;
      width: 420px;
      display: flex;
      flex-direction: column;
      align-items: center;
      animation: fadeUp .5s ease forwards;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .title {
      font-size: 26px;
      color: #FFD600;
      text-shadow: 0 0 10px #FFD600;
      margin-bottom: 12px;
    }

    .select-style {
      width: 90%;
      padding: 8px;
      border-radius: 8px;
      border: 2px solid #00BFFF;
      background: rgba(0, 0, 0, 0.6);
      color: #fff;
      margin-bottom: 22px;
      font-family: 'Luckiest Guy', cursive;
      box-shadow: 0 0 10px #00BFFF;
      transition: .3s;
    }

    .select-style:hover {
      transform: scale(1.03);
      box-shadow: 0 0 14px #FFD600;
    }

    #vidaContainer {
      width: 260px;
      height: 22px;
      background: rgba(0, 0, 0, 0.6);
      border: 2px solid #FFD600;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 0 10px #FFD600;
    }

    #vidaBar {
      width: 100%;
      height: 100%;
      transition: width 0.5s;
    }

    .vida-wrapper {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 20px;
    }

    .attack-button {
      background: linear-gradient(90deg, #8A2BE2, #00BFFF);
      border: none;
      padding: 12px 30px;
      color: #fff;
      border-radius: 12px;
      cursor: pointer;
      font-size: 22px;
      text-shadow: 0 0 5px #000;
      box-shadow: 0 0 25px #8A2BE2;
      transition: .3s;
      animation: pulse 2s infinite ease-in-out;
    }

    .attack-button:hover {
      transform: scale(1.08);
      box-shadow: 0 0 40px #00BFFF;
    }

    @keyframes pulse {
      0% {
        box-shadow: 0 0 20px #8A2BE2;
      }

      50% {
        box-shadow: 0 0 40px #00BFFF;
      }

      100% {
        box-shadow: 0 0 20px #8A2BE2;
      }
    }
  </style>

</head>

<body>
  <div class="background-image"></div>

  <div class="waiting-container">
    <h2 class="welcome-text">Bienvenido <?php echo $fila['user_name']; ?>, estás en la sala #<?php echo $id_sala; ?></h2>

    <form method="post" id="datosPartida" class="form-card">

      <h1 class="title">Enemigos</h1>
      <select id="enemigo" class="select-style">
        <option value="">Selecciona un enemigo</option>
        <?php
        $control = $con->prepare(query: "SELECT * FROM detalle d INNER JOIN user u ON d.id_player = u.id_user INNER JOIN avatar ON u.id_avatar = avatar.id_avatar INNER JOIN rango ON u.id_rango = rango.id_rango WHERE d.id_sala = $id_sala AND u.id_user != $id_user");
        $control->execute();

        while ($fila1 = $control->fetch(mode: PDO::FETCH_ASSOC)) {
          echo "<option value=" . $fila1['id_user'] . ">" . $fila1['user_username'] . "</option>";
        }
        ?>
      </select>

      <h1 class="title">Arma</h1>
      <?php
      $id_rango = $fila['id_rango'];
      if ($id_rango == 1) {
        $armas = $con->prepare(query: "SELECT * FROM armas WHERE id_arma = 19");
        $armas->execute();
      } elseif ($id_rango == 2) {
        $armas = $con->prepare(query: "SELECT * FROM armas WHERE id_arma = 2 OR id_arma = 3");
        $armas->execute();
      } else {
        $armas = $con->prepare(query: "SELECT * FROM armas");
        $armas->execute();
      }
      ?>
      <select id="arma" class="select-style">
        <option value="">Selecciona un arma</option>
        <?php
        while ($g_armas = $armas->fetch(mode: PDO::FETCH_ASSOC)) {
          echo "<option value=" . $g_armas['id_arma'] . ">" . $g_armas['arma_name'] . "</option>";
        }
        ?>
      </select>

      <h1 class="title">Ataque</h1>
      <select id="disparo" class="select-style">
        <option value="">Seleccione</option>
        <option value="cabeza">Disparo cabeza</option>
        <option value="cuerpo">Disparo cuerpo</option>
      </select>

      <div class="vida-wrapper">
        <label>VIDA</label>
        <div id="vidaContainer">
          <div id="vidaBar"></div>
        </div>
      </div>

      <button type="submit" name="crear" class="attack-button">¡ATACAR!</button>

    </form>

  </div>



  <script>
    const form = document.getElementById("datosPartida");

    form.addEventListener("submit", async function(event) {
      event.preventDefault();

      const formData = new FormData();
      formData.append("enemigo", document.getElementById("enemigo").value);
      formData.append("arma", document.getElementById("arma").value);
      formData.append("disparo", document.getElementById("disparo").value);
      formData.append("id_detalle", "<?php echo $id_detalle ?>");

      try {
        const response = await fetch("./guardar_datos.php", {
          method: "POST",
          body: formData,
        });

        const result = await response.json();

        if (result.error) {
          alert(result.error);
          return;
        }

        if (result.dead) {
          alert(result.message);
          setTimeout(() => {
            window.location = result.redirect;
          }, 1500);
          return;
        }

        if (result.message) {
          let msg = result.message;
          if (typeof result.points_awarded !== 'undefined') {
            msg += ` (+${result.points_awarded} puntos)`;
          }
          alert(msg);
        }

        if (result.winner) {
          if (result.winner_message) alert(result.winner_message);
          const dest = result.redirect ? result.redirect : 'index.php';
          setTimeout(() => {
            window.location = dest;
          }, 2000);
          return;
        }

      } catch (error) {
        console.error(error);
      }
    });
  </script>

  <script>
    setInterval(async () => {
      const res = await fetch("check_estado.php?id_detalle=<?php echo $id_detalle ?>");
      const data = await res.json();

      if (data.dead) {
        alert("💀 Has sido eliminado!");
        window.location = "index.php";
      }

      if (data.winner) {
        alert("🏆 ¡Ganaste la partida!");
        window.location = "index.php";
      }

    }, 2000);
  </script>

  <script>
    setInterval(async () => {
      const res = await fetch("get_vida.php?id_detalle=<?php echo $id_detalle ?>");
      const data = await res.json();

      const vidaBar = document.getElementById("vidaBar");
      vidaBar.style.width = data.vida + "%";

      if (data.vida > 60) vidaBar.style.background = "green";
      else if (data.vida > 30) vidaBar.style.background = "yellow";
      else vidaBar.style.background = "red";

    }, 1500);
  </script>

</body>

</html>
