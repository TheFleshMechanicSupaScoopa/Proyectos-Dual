<?php
require_once 'conection.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    try {
        $conexion = new Conexion();
        $db = $conexion->conectar();

        
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE USUARIO = :usuario");
        $stmt->execute([':usuario' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && $password===$user['CONTRASENA']) {
            
            $_SESSION['user_id'] = $user['ID_U'];
            $_SESSION['usuario'] = $user['USUARIO'];   
            $_SESSION['nombre']  = $user['NOMBRE'];    
            $_SESSION['apellidos'] = $user['APELLIDOS'];
            $_SESSION['tiposusuarios'] = $user['ID_TU'];

            
            switch ($user['ID_TU']) {
                case 1:
                    header("Location: ../home/admindashboard.php");
                    break;
                case 2:
                    header("Location: ../home/docentedashboard.php");
                    break;
                case 3:
                    header("Location: ../home/alumnodashboard.php");
                    break;
                default:
                    header("Location: ../home/index.html");
            }
        } else {
            echo "Usuario o contraseña incorrectos.";
        }
    } catch (PDOException $e) {
        echo "Error en la consulta: " . $e->getMessage();
    }
}
