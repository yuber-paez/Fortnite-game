<?php
$host = 'localhost';
$dbname = 'fortnite';
$username = 'root';
$password = '';


try {
    $pdo = new PDO(dsn: "mysql:host=$host;dbname=$dbname;charset=utf8", username: $username, password: $password);
    $pdo->setAttribute(attribute: PDO::ATTR_ERRMODE, value: PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = trim(string: $_POST['nombre']);
        $cabeza = trim(string: $_POST['dano_cabeza']);
        $cuerpo = trim(string: $_POST['dano_cuerpo']);
        $balas = trim(string: $_POST['balas']);
        $tipo = trim(string: $_POST['tipo_arma']);
        

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['imagen']['tmp_name'];
            $fileName = $_FILES['imagen']['name'];
            $fileSize = $_FILES['imagen']['size'];
            $fileType = $_FILES['imagen']['type'];


            $allowedTypes = ['image/png', 'image/jpeg', 'image/gif', 'image/webp'];
            if (!in_array($fileType, $allowedTypes)) {
                die(json_encode(['error' => 'Solo se permiten imágenes PNG, JPG, GIF o WEBP.']));
            }



            $uploadDir = '../../uploads/';



            if (!is_dir(filename: $uploadDir)) {
                mkdir(directory: $uploadDir, permissions: 0777, recursive: true);
            }

            $newFileName = uniqid() . '_' . $fileName;
            $destPath = $uploadDir . $newFileName;

            if (!move_uploaded_file(from: $fileTmpPath, to: $destPath)) {
                die(json_encode(value: ['error' => 'Error al subir imagen']));
            }

            $imagen = $destPath;

            $stmt = $pdo->prepare(query: "INSERT INTO armas
            (arma_name, arma_dano_cabeza, arma_dano_cuerpo, arma_foto, arma_cant_balas, arma_id_tip_arma)
            VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute(params: [$name, $cabeza, $cuerpo, $imagen, $balas, $tipo]);

            echo json_encode(value: ['message' => 'Datos guardados correctamente.']);
        } else {
            echo json_encode(value: ['error' => 'Error al subir imagen.']);
        }
    } else {
        echo json_encode(value: ['error' => 'Metodo no permitido.']);
    }
} catch (Exception $e) {
    echo json_encode(value: ['error' => 'Error en el servidor: ' . $e->getMessage()]);
}

