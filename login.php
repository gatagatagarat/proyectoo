<?php
session_start();

// Conexión a la base de datos
$host = "localhost";
$user = "root";
$clave = "";
$bd = "login";
$con = mysqli_connect($host, $user, $clave, $bd);

// Verificar la conexión
if (!$con) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Verificar si se envió el formulario de inicio de sesión
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = $_POST['password'];

    // Consultar el usuario en la base de datos
    $query = "SELECT * FROM usuarios WHERE username = '$username'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) == 1) {
        // Recuperar los datos del usuario
        $user = mysqli_fetch_assoc($result);

        // Verificar la contraseña con hash
        if (password_verify($password, $user['password'])) {
            // Inicio de sesión exitoso
            $_SESSION['username'] = $user['username'];
            $_SESSION['tipo_usuario'] = $user['tipo_usuario'];

            // Redirigir al dashboard u otra página
            header("Location: dashboard.php");
            exit();
        } else {
            // Contraseña incorrecta
            echo "<script>alert('Contraseña incorrecta');</script>";
            echo "<script>window.location.href = 'index.php';</script>";
        exit;
        
        }
    } else {
        // Usuario no encontrado
        echo "<script>alert('Usuario no encontrado');</script>";

        echo "<script>window.location.href = 'index.php';</script>";
        exit;
    }
}

// Cerrar la conexión
mysqli_close($con);
?>