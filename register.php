<?php
$host = "localhost";
$user = "root";
$clave = "";
$bd = "login";
$con = mysqli_connect($host, $user, $clave, $bd);

if (!$con) {
    die("Error de conexión: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nombre = mysqli_real_escape_string($con, $_POST['first-name']);
    $apellido = mysqli_real_escape_string($con, $_POST['last-name']);
    $cedula = mysqli_real_escape_string($con, $_POST['cedula']);
    $tipo_usuario = mysqli_real_escape_string($con, $_POST['tipo_usuario']);

    $semestre = $tipo_usuario === 'estudiante' ? (int) $_POST['semester'] : null;
    $carrera = $tipo_usuario === 'estudiante' ? (int) $_POST['career'] : null;

    // Verificar si la cédula ya existe en la base de datos
    $queryCedula = "SELECT id FROM usuarios WHERE cedula = '$cedula'";
    $resultCedula = mysqli_query($con, $queryCedula);

    if (mysqli_num_rows($resultCedula) > 0) {
        // Si la cédula ya está registrada, mostrar un mensaje de error
        header("Location: index.php?error=cedula&show=registro");
        exit;
    }

    $queryUsuario = "INSERT INTO usuarios (username, password, nombre, apellido, cedula, semestre, carrera, tipo_usuario)
                     VALUES ('$username', '$password', '$nombre', '$apellido', '$cedula',
                             " . ($semestre ? $semestre : 'NULL') . ",
                             " . ($carrera ? $carrera : 'NULL') . ",
                             '$tipo_usuario')";

    if (mysqli_query($con, $queryUsuario)) {
        echo "<script>alert('Usuario registrado exitosamente.');</script>";
        $estudiante_id = mysqli_insert_id($con);

        if ($tipo_usuario === 'estudiante' && $carrera) {
            // Consultar cursos de la carrera seleccionada
            $queryCursos = "SELECT id FROM cursos WHERE carrera_id = $carrera";
            $resultCursos = mysqli_query($con, $queryCursos);

            if ($resultCursos) {
                while ($curso = mysqli_fetch_assoc($resultCursos)) {
                    $curso_id = $curso['id'];
                    // Insertar notas por curso
                    $queryNotasCurso = "INSERT INTO notas (estudiante_id, curso_id, carrera_id, nota1, nota2, nota3)
                                        VALUES ($estudiante_id, $curso_id, $carrera, 0, 0, 0)";
                    if (!mysqli_query($con, $queryNotasCurso)) {
                        $errorMessage = " Error al asignar notas para el curso: " . mysqli_error($con);
                        echo "<script>alert('$errorMessage');</script>";
                        echo "<script>window.location.href = 'index.php';</script>";
                        exit;
                    }
                }
                echo "<script>alert('Notas de cursos asignadas exitosamente.');</script>";
                echo "<script>window.location.href = 'index.php';</script>";
                exit;
            } else {
                $errorMessage = "Error al obtener los cursos: " . mysqli_error($con);
                echo "<script>alert('$errorMessage');</script>";
                echo "<script>window.location.href = 'index.php';</script>";
                exit;
            }
        }
        echo "<script>window.location.href = 'index.php';</script>";
        exit;
    } else {
        $errorMessage = "Error al registrar el usuario: " . mysqli_error($con);
        echo "<script>alert('$errorMessage');</script>";
        echo "<script>window.location.href = 'index.php';</script>";
        exit;
    }
}

mysqli_close($con);
?>
