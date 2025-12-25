<?php
session_start();
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();


?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pregunta Fortnite Style</title>
    <style>
        /* ======== Fondo tipo lobby ======== */
        body {
            margin: 0;
            font-family: 'Luckiest Guy', sans-serif;
            background-image: url('resources/img/lobby.jpg');
            background-size: cover;
            background-position: center;
            filter: brightness(0.9);
            overflow: hidden;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }

        /* Contenedor principal */
        .quiz-container {
            position: relative;
            margin: auto;
            top: 0;
            left: 0;
            transform: none;
            background: rgba(0, 0, 0, 0.5);
            border: 2px solid #FFD600;
            box-shadow: 0 0 15px #FFD600;
            border: 3px solid #00BFFF;
            border-radius: 15px;
            width: 600px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 0 25px #00BFFF;
            backdrop-filter: blur(5px);
        }

        /* Título/Pregunta */
        .question-title {
            font-size: 26px;
            margin-bottom: 20px;
            color: #FFD600;
            text-shadow: 0 0 10px #00BFFF;
        }

        /* Botones de respuesta */
        .answer-btn {
            display: block;
            width: 80%;
            margin: 10px auto;
            padding: 14px;
            font-size: 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            background: linear-gradient(90deg, #8A2BE2, #00BFFF);
            color: #fff;
            box-shadow: 0 0 15px #8A2BE2;
            letter-spacing: 1px;
            transition: 0.3s ease;
        }

        .answer-btn:hover {
            transform: scale(1.05);
            background: linear-gradient(90deg, #00BFFF, #1E90FF);
            box-shadow: 0 0 30px #00BFFF;
        }

        /* Animación flotante tipo personaje */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .quiz-container {
            animation: float 3s infinite ease-in-out;
        }
    </style>
</head>

<?php
$buscar = $con->prepare(query:"SELECT * FROM questions ORDER BY RAND() LIMIT 1");
$buscar->execute();
$consulta = $buscar->fetch(mode: PDO::FETCH_ASSOC);
$consult = $consulta['id_question'];

?>

<body>
    <div class="quiz-container">
        <h2 class="question-title"><?php echo $consulta['question']; ?></h2>
        <form method="post">
            <button class="answer-btn" type="submit" name="respuesta" value="1">
                <?php echo $consulta['rta_a']; ?>
            </button>

            <button class="answer-btn" type="submit" name="respuesta" value="2">
                <?php echo $consulta['rta_b']; ?>
            </button>

            <button class="answer-btn" type="submit" name="respuesta" value="3">
                <?php echo $consulta['rta_c']; ?>
            </button>

            <button class="answer-btn" type="submit" name="respuesta" value="4">
                <?php echo $consulta['rta_d']; ?>
            </button>

            <input type="hidden" name="id_question" value="<?php echo $consult; ?>">

        </form>
    </div>

<?php
    if (isset($_POST['respuesta'])) {

    $idRespuesta = $_POST['respuesta'];
    $idQuestion = $_POST['id_question'];

    $verificar_respuesta = $con->prepare(" SELECT * FROM questions
    WHERE id_question = :idq AND id_respuesta = :idr
    ");
    $verificar_respuesta->bindParam(':idq', $idQuestion);
    $verificar_respuesta->bindParam(':idr', $idRespuesta);

    $verificar_respuesta->execute();

    $encontro = $verificar_respuesta->fetch(PDO::FETCH_ASSOC);

    if ($encontro) {
    echo "<script>
        alert('RESPUESTA CORRECTA');
        window.location.href='partida.php?id_sala=" . $_GET['id_sala'] . "';
    </script>";
    } else {
    echo "<script>
        alert('RESPUESTA INCORRECTA. NO PUEDES JUGAR');
        window.location.href = 'index.php';
    </script>";
    }
    }
?>

</body>

</html>