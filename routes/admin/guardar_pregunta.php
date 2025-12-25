<?php
$host = 'localhost';
$dbname = 'fortnite';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        // Recibiendo los datos del formulario
        $nombre = trim($_POST['nombre'] ?? '');
        $rta_a = trim($_POST['rta_a'] ?? '');
        $rta_b = trim($_POST['rta_b'] ?? '');
        $rta_c = trim($_POST['rta_c'] ?? '');
        $rta_d = trim($_POST['rta_d'] ?? '');
        $rta_correcta = trim($_POST['rta_correcta'] ?? '');

        // Validación básica
        if (!$nombre || !$rta_a || !$rta_b || !$rta_c || !$rta_d || !$rta_correcta) {
            echo json_encode(['error' => 'Todos los campos son obligatorios.']);
            exit;
        }

        // Guardar en la base de datos
        $stmt = $pdo->prepare("INSERT INTO questions (question, rta_a, rta_b, rta_c, rta_d, id_respuesta) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $rta_a, $rta_b, $rta_c, $rta_d, $rta_correcta]);

        echo json_encode(['message' => 'Pregunta guardada correctamente.']);
    } else {
        echo json_encode(['error' => 'Método no permitido.']);
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'Error en el servidor: ' . $e->getMessage()]);
}
