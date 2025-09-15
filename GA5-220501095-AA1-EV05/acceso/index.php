<?php
session_start();

if (!isset($_SESSION['intentos'])) {
    $_SESSION['intentos'] = 0;
}

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $contraseña = trim($_POST['contraseña'] ?? ''); // mantiene tu name actual

    if ($nombre === "" || $contraseña === "") {
        $mensaje = '<div class="alert alert-danger" role="alert"> Campos vacíos</div>';
    } else {
        $archivo = "usuarios.json";

        if (!file_exists($archivo)) {
            $mensaje = "<div class='alert alert-danger'> No hay usuarios registrados</div>";
        } else {
            $usuarios = json_decode(file_get_contents($archivo), true);
            if (!is_array($usuarios)) $usuarios = [];

            $encontrado = false;
            foreach ($usuarios as $usuario) {
                // acepta tanto 'contraseña' como 'contrasena' en el JSON
                $storedNombre = $usuario['nombre'] ?? '';
                $storedContrasena = $usuario['contraseña'] ?? ($usuario['contrasena'] ?? '');

                if ($storedNombre === $nombre && $storedContrasena === $contraseña) {
                    $encontrado = true;
                    $_SESSION['Usuario'] = ($usuario['nombre'] ?? $nombre) . (isset($usuario['apellido']) ? ' ' . $usuario['apellido'] : '');
                    $_SESSION['intentos'] = 0;

                    error_log("Login OK: $nombre");
                    if (!headers_sent($file, $line)) {
                        header("Location: /Dashboard/dashboard.php");
                        exit;
                    }
                }
            }

            if (!$encontrado) {
                $usuarioExiste = false;
                foreach ($usuarios as $usuario) {
                    if (($usuario['nombre'] ?? '') === $nombre) {
                        $usuarioExiste = true;
                        break;
                    }
                }

                if ($usuarioExiste) {
                    if ($_SESSION['intentos'] < 3) {
                        $_SESSION['intentos']++;
                        $mensaje = "<div class='alert alert-danger' role='alert'>
                                        Contraseña incorrecta, intento #{$_SESSION['intentos']} de 3
                                    </div>";
                    } else {
                        $mensaje = '<div class="alert alert-danger" role="alert"> Usuario bloqueado</div>';
                    }
                } else {
                    $mensaje = "<div class='alert alert-warning'> Ese usuario no está registrado</div>";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/estilos/style.css">
</head>
<body>
    <div class="card_grande">
        <div class="card_pequeño">
            <div class="card-body">
                <h5 class="card-title">Formulario Usuario</h5>

                <?php if (!empty($mensaje)) echo $mensaje; ?>

                <form action="index.php" method="post">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre Usuario</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Digite su nombre">
                    </div>

                    <div class="mb-3">
                        <label for="contraseña" class="form-label">Contraseña Usuario</label>
                        <input type="password" name="contraseña" id="contraseña" class="form-control" placeholder="Digite su contraseña">
                    </div>
                    <div class="centrar_link"><p>¿No tienes cuenta? <a href="formulario_registro.php">Regístrate aquí</a></p></div>
                    

                    <div class="centrar_botones">
                        <button type="submit" class="btn btn-success">Enviar</button>
                        <button type="reset" class="btn btn-danger">Borrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
