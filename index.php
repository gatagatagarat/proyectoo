<?php
$host = "localhost";
$user = "root";
$clave = "";
$bd = "login";
$con = mysqli_connect($host, $user, $clave, $bd);

// Verifica la conexión
if (!$con) {
    die("Error de conexión: " . mysqli_connect_error());
}

session_start();

$mensaje_error = '';
$mostrar_registro = false;

if (isset($_GET['error']) && $_GET['error'] === 'cedula') {
    $mensaje_error = "⚠️ La cédula ya está registrada. Intenta con otra.";
    $mostrar_registro = true;
}


// Verificar si existe una sesión y el tipo de usuario
if (isset($_SESSION['username']) || isset($_SESSION['tipo_usuario'])) {
    header("Location: dashboard.php");
    exit();
}

// Consulta para obtener las carreras de la base de datos
$carreras_query = "SELECT id, nombre FROM carreras";
$carreras_result = mysqli_query($con, $carreras_query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Notas</title>
    <link rel="icon" href="GN.png" type="image/png">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <div class="area">
        <ul class="circles">
            <li></li><li></li><li></li><li></li><li></li>
            <li></li><li></li><li></li><li></li><li></li>
        </ul>
        <div class="form-container">
        <!-- Formulario de Iniciar Sesión -->
         <div class="container" id="login-form">
            <h2>Iniciar Sesión</h2>
            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="username">Usuario</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">Iniciar Sesión</button>
            </form>
            <div class="toggle-link">
                <p>¿No tienes cuenta? <a href="javascript:void(0);" onclick="toggleForm()">Crear Usuario</a></p>
            </div>
        </div>

        <!-- Formulario de Crear Usuario -->
        <div class="container" id="register-form" style="display: none;">
            <h2>Crear Usuario</h2>

            <?php if ($mensaje_error && $mostrar_registro): ?>
                <div class="alerta"><?php echo $mensaje_error; ?></div>
            <?php endif; ?>

            <form action="register.php" method="POST">
                <div class="form-group">
                    <label for="first-name">Nombre</label>
                    <input type="text" id="first-name" name="first-name" required>
                </div>
                <div class="form-group">
                    <label for="last-name">Apellido</label>
                    <input type="text" id="last-name" name="last-name" required>
                </div>
                <div class="form-group">
                    <label for="username">Usuario</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="cedula">Cédula</label>
                    <input type="number" id="cedula" name="cedula" oninput="this.value = this.value.replace(/\D+/g, '')" required>
                </div>
                <div class="form-group">
                    <label for="tipo_usuario">Rol</label>
                    <select id="tipo_usuario" name="tipo_usuario" required onchange="toggleStudentFields()">
                        <option value="estudiante">Estudiante</option>
                        <option value="docente">Docente</option>
                    </select>
                </div>
                <div id="student-fields">
                    <div class="form-group">
                        <label for="semester">Semestre que cursas</label>
                        <input type="number" id="semester" name="semester" min="1" max="10" oninput="this.value = this.value.replace(/\D+/g, '')">
                    </div>
                    <div class="form-group">
                        <label for="career">Carrera Universitaria</label>
                        <select id="career" name="career">
                            <?php
                            if ($carreras_result && mysqli_num_rows($carreras_result) > 0) {
                                while ($row = mysqli_fetch_assoc($carreras_result)) {
                                    echo "<option value='" . $row['id'] . "'>" . $row['nombre'] . "</option>";
                                }
                            } else {
                                echo "<option value=''>No hay carreras disponibles</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <button type="submit">Crear Usuario</button>
            </form>
            <div class="toggle-link">
                <p>¿Ya tienes cuenta? <a href="javascript:void(0);" onclick="toggleForm()">Iniciar Sesión</a></p>
            </div>
        </div>
    </div>

    <script>
        function toggleForm() {
            var loginForm = document.getElementById("login-form");
            var registerForm = document.getElementById("register-form");
            if (loginForm.style.display === "none") {
                loginForm.style.display = "block";
                registerForm.style.display = "none";
            } else {
                loginForm.style.display = "none";
                registerForm.style.display = "block";
            }
        }

        function toggleStudentFields() {
            var role = document.getElementById("tipo_usuario").value;
            var studentFields = document.getElementById("student-fields");
            if (role === "docente") {
                studentFields.style.display = "none";
            } else {
                studentFields.style.display = "block";
            }
        }
    </script>

<script>
    function toggleForm() {
        var loginForm = document.getElementById("login-form");
        var registerForm = document.getElementById("register-form");
        if (loginForm.style.display === "none") {
            loginForm.style.display = "block";
            registerForm.style.display = "none";
        } else {
            loginForm.style.display = "none";
            registerForm.style.display = "block";
        }
    }

    function toggleStudentFields() {
        var role = document.getElementById("tipo_usuario").value;
        var studentFields = document.getElementById("student-fields");
        if (role === "docente") {
            studentFields.style.display = "none";
        } else {
            studentFields.style.display = "block";
        }
    }

    // Mostrar automáticamente el formulario de registro si viene con show=registro
    window.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        if (params.get('show') === 'registro') {
            document.getElementById("login-form").style.display = "none";
            document.getElementById("register-form").style.display = "block";
        }
    });
</script>

</body>
</html>

<?php
// Cierra la conexión a la base de datos
mysqli_close($con);
?>
