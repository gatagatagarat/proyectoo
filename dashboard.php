<?php
session_start();

// Verificar si existe una sesión y el tipo de usuario
if (!isset($_SESSION['username']) || !isset($_SESSION['tipo_usuario'])) {
    header("Location: ./");
    exit();
}

$host = "localhost";
$user = "root";
$clave = "";
$bd = "login";
$con = mysqli_connect($host, $user, $clave, $bd);

// Obtener nombre y apellido del usuario actual
$user_id_query = "SELECT nombre, apellido FROM usuarios WHERE username = ?";
$stmt = mysqli_prepare($con, $user_id_query);
mysqli_stmt_bind_param($stmt, "s", $_SESSION['username']);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $nombre_usuario, $apellido_usuario);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);


if (!$con) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Eliminar solo el curso de un estudiante si el usuario es docente y envía el formulario de eliminación
if ($_SESSION['tipo_usuario'] == 'docente' && isset($_GET['eliminar_curso_id']) && isset($_GET['estudiante_id'])) {
    $estudiante_id = intval($_GET['estudiante_id']);
    $curso_id = intval($_GET['eliminar_curso_id']);

    // Eliminar solo las notas del curso específico del estudiante
    $query = "DELETE FROM notas WHERE estudiante_id = ? AND curso_id = ?";
    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, "ii", $estudiante_id, $curso_id);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Curso eliminado exitosamente.'); window.location.href = 'dashboard.php';</script>";
    } else {
        echo "<script>alert('Error al eliminar el curso: " . mysqli_error($con) . "');</script>";
    }
}


// Variables para el estado de la operación
$mensaje = '';


// Actualizar notas si el usuario es docente y envía el formulario
if ($_SESSION['tipo_usuario'] == 'docente' && $_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['estudiante_id'], $_POST['curso_id'], $_POST['nota1'], $_POST['nota2'], $_POST['nota3'])) {
        $estudiante_id = intval($_POST['estudiante_id']);
        $curso_id = intval($_POST['curso_id']);
        $nota1 = floatval($_POST['nota1']);
        $nota2 = floatval($_POST['nota2']);
        $nota3 = floatval($_POST['nota3']);

        // Actualizar notas en la base de datos
        $query = "UPDATE notas SET nota1 = ?, nota2 = ?, nota3 = ? WHERE estudiante_id = ? AND curso_id = ?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, "dddii", $nota1, $nota2, $nota3, $estudiante_id, $curso_id);

        if (mysqli_stmt_execute($stmt)) {
            $mensaje = "Notas actualizadas exitosamente";
        } else {
            $mensaje = "Error al actualizar las notas: " . mysqli_error($con);
        }
    }
}

// Obtener lista de estudiantes, sus notas y cursos
$query = "SELECT u.id AS estudiante_id, u.nombre, u.username, u.apellido, c.nombre AS carrera, cu.nombre AS curso, cu.id AS curso_id,
                 n.nota1, n.nota2, n.nota3
          FROM usuarios u
          LEFT JOIN notas n ON u.id = n.estudiante_id
          LEFT JOIN carreras c ON n.carrera_id = c.id
          LEFT JOIN cursos cu ON n.curso_id = cu.id
          WHERE u.tipo_usuario = 'estudiante'";
$result = mysqli_query($con, $query);

if (!$result) {
    die("Error en la consulta: " . mysqli_error($con));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Notas</title>
    <link rel="icon" href="GN.png" type="image/png">
    <link href='dashboard.css' rel='stylesheet'>
    <script>
    function eliminarCurso(estudianteId, cursoId) {
        if (confirm("¿Estás seguro de que deseas eliminar este curso para este estudiante?")) {
            window.location.href = `?eliminar_curso_id=${cursoId}&estudiante_id=${estudianteId}`;
        }
    }

    function confirmarCierreSesion(event) {
        event.preventDefault();
        if (confirm("¿Estás seguro de que deseas cerrar sesión?")) {
            window.location.href = "logout.php";
        }
    }
    </script>
</head>
<body>
<div class="area">
        <ul class="circles">
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
        </ul>
    </div>
<div class="container">
    <h2>Gestión de Notas</h2>

    <p>Bienvenido, <?php echo htmlspecialchars($nombre_usuario . " " . $apellido_usuario); ?>.</p>
        <?php if ($_SESSION['tipo_usuario'] == 'docente'): ?>
            <p>Puede editar las notas de los estudiantes.</p> &nbsp;
        <?php else: ?>
            <p>Puede ver sus notas.</p> &nbsp;
        <?php endif; ?>


    <?php if ($mensaje != ''): ?>
        <script>alert('<?php echo $mensaje; ?>');</script>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Estudiante</th>
                <th>Carrera</th>
                <th>Curso</th>
                <th>Nota 1</th>
                <th>Nota 2</th>
                <th>Nota 3</th>
                <th>Nota Definitiva</th>
                <?php if ($_SESSION['tipo_usuario'] == 'docente'): ?>
                    <th>Acciones</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $nota1 = isset($row['nota1']) ? (float)$row['nota1'] : 0.0;
                    $nota2 = isset($row['nota2']) ? (float)$row['nota2'] : 0.0;
                    $nota3 = isset($row['nota3']) ? (float)$row['nota3'] : 0.0;
                    $definitiva = ($nota1 * 0.3) + ($nota2 * 0.3) + ($nota3 * 0.4);
            ?>
                <tr>
                    <?php if ($_SESSION['tipo_usuario'] == 'docente'): ?>
                        <td><?php echo htmlspecialchars($row['nombre'] . " " . $row['apellido']); ?></td>
                        <form method="post">
                            <input type="hidden" name="estudiante_id" value="<?php echo $row['estudiante_id']; ?>">
                            <input type="hidden" name="curso_id" value="<?php echo $row['curso_id']; ?>">
                            <td><?php echo htmlspecialchars($row['carrera']); ?></td>
                            <td><?php echo htmlspecialchars($row['curso']); ?></td>
                            <td><input type="number" name="nota1" max="5" min="0" step="0.01" value="<?php echo number_format($nota1, 1); ?>" required></td>
                            <td><input type="number" name="nota2" max="5" min="0" step="0.01" value="<?php echo number_format($nota2, 1); ?>" required></td>
                            <td><input type="number" name="nota3" max="5" min="0" step="0.01" value="<?php echo number_format($nota3, 1); ?>" required></td>
                            <td><?php echo number_format($definitiva, 1); ?></td>
                            <td>
                                <button type="submit">Guardar</button>
                                <button type="button" class="btn-delete" onclick="eliminarCurso(<?php echo $row['estudiante_id']; ?>, <?php echo $row['curso_id']; ?>)">Eliminar Curso</button>
                            </td>

                        </form>
                    <?php elseif ($_SESSION["username"] == $row["username"]): ?>
                        <td><?php echo htmlspecialchars($row['nombre'] . " " . $row['apellido']); ?></td>
                        <td><?php echo htmlspecialchars($row['carrera']); ?></td>
                        <td><?php echo htmlspecialchars($row['curso']); ?></td>
                        <td><?php echo number_format($nota1, 1); ?></td>
                        <td><?php echo number_format($nota2, 1); ?></td>
                        <td><?php echo number_format($nota3, 1); ?></td>
                        <td><?php echo number_format($definitiva, 1); ?></td>
                        <td>-</td>
                    <?php endif; ?>
                </tr>
            <?php
                }
            } else {
                echo "<tr><td colspan='8'>No hay datos disponibles.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <a href="#" onclick="confirmarCierreSesion(event)">Cerrar sesión</a>
</div>

<!-- Modal -->
<div id="customAlert" class="modal">
    <div class="modal-content">
        <h3 id="alertTitle">Confirmar</h3>
        <p id="alertMessage">¿Estás seguro de que deseas eliminar este curso para este estudiante?</p>
        <button id="confirmDeleteButton" class="btn-delete">Eliminar</button>
        <button onclick="cerrarModal()" style="background-color: #8e44ad;">Cancelar</button>
    </div>
</div>

<script>
    function mostrarModal(titulo, mensaje) {
        var modal = document.getElementById("customAlert");
        var tituloElemento = document.getElementById("alertTitle");
        var mensajeElemento = document.getElementById("alertMessage");
        tituloElemento.textContent = titulo;
        mensajeElemento.textContent = mensaje;
        modal.style.display = "block";
    }

    function cerrarModal() {
        var modal = document.getElementById("customAlert");
        modal.style.display = "none";
    }

    function eliminarCurso(estudianteId, cursoId) {
        mostrarModal("Confirmar", "¿Estás seguro de que deseas eliminar este curso para este estudiante?");
        document.getElementById("confirmDeleteButton").onclick = function() {
            // Redirige a la URL con los parámetros para eliminar el curso específico
            window.location.href = `?eliminar_curso_id=${cursoId}&estudiante_id=${estudianteId}`;
        };
    }
</script>


</body>
</html>
