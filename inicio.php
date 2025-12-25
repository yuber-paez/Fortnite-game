<?php
session_start();
require_once("./db/conection.php");
$db = new Database;
$con = $db->conectar();
date_default_timezone_set('America/Bogota');

if (isset($_POST['iniciar'])) {
    $username = $_POST['username'];
    $password = htmlentities(addslashes($_POST['password']));

    $activo = $con->prepare(query: "SELECT user_ultimo FROM user WHERE user_username = '$username'");
    $activo->execute();
    $res = $activo->fetch(mode: PDO::FETCH_ASSOC);

    if ($res) {
        
        $ultimo = new DateTime($res['user_ultimo']);
        $hoy = new DateTime();

        $dias = $hoy->diff($ultimo)->days;

        if ($dias > 10) {
            $bloquear = $con->prepare(query: "UPDATE user SET id_estado = 2 WHERE user_username = '$username'");
            $bloquear->execute();

            echo "<script>alert('TU CUENTA HA SIDO BLOQUEADA POR INACTIVIDAD DE 10 DIAS.'); window.location='index.html';</script>";
            exit;
        } else {
            $sql = $con->prepare(query: "SELECT * FROM user WHERE user_username = '$username' AND id_estado = 1");
            $sql->execute();
            $fila = $sql->fetch(mode: PDO::FETCH_ASSOC);

            if ($fila) {
                if ($fila['id_estado'] == 2) {
                    echo "<script>alert('Tu cuenta ha sido bloqueada por inactividad de 10 dias.'); window.location='index.html';</script>";
                    exit;
                }
                if (password_verify($password, $fila['user_password'])) {
                    $_SESSION['id_user'] = $fila['id_user'];
                    $_SESSION['rol'] = $fila['id_rol'];
                    $date = date("Y-m-d H:i:s");
                    $id_rol = $_SESSION['rol'];
                    $id_user = $_SESSION['id_user'];
                    $update = $con->prepare(query: "UPDATE user SET user_ultimo = '$date' WHERE id_user = $id_user");
                    $update->execute();
                    if ($_SESSION['rol'] == 1) {

                        header("Location: ./routes/admin/index.php");
                        exit();
                    }
                    if ($_SESSION['rol'] == 2) {
                        header("Location: ./routes/player/index.php");
                        exit();
                    }
                } else {
                    echo '<script>alert ("CONTRASEÑA INCORRECTA");</script>';
                }
            } else {
                echo '<script>alert ("SU USUARIO ESTA INACTIVO");</script>';
            }
        }
    }
}
