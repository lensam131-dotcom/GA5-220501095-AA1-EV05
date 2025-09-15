<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="/estilos/formulario_index.css">
    <title>formulario de registro</title>
</head>

<body>
    <div class="card_grande">
        <div class="card_pequeño">
            <div class="card-body">
                <h5 class="card-title">Formulario Usuario</h5>
                <form action="formulario_registro.php" method="post">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre Usuario</label>
                        <input type="text" name="nombre" id="nombre" class="form-control"
                            placeholder="Digite su nombre">
                    </div>
                    <div class="mb-3">
                        <label for="apellido" class="form-label">Apellido Usuario</label>
                        <input type="text" name="apellido" id="apellido" class="form-control"
                            placeholder="Digite su apellido">
                    </div>
                    <div class="mb-3">
                        <label for="cedula" class="form-label">Cedula Usuario</label>
                        <input type="number" name="cedula" id="cedula" class="form-control"
                            placeholder="Digite su cedula">
                    </div>
                    <div class="mb-3">
                        <label for="contraseña" class="form-label">Contraseña Usuario</label>
                        <input type="password" name="contraseña" id="contraseña" class="form-control"
                            placeholder="Digite su contraseña">
                    </div>
                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha Nacimiento</label>
                        <input type="date" name="fecha" id="fecha" class="form-control">
                    </div>
                    <form id="formRegistro" onsubmit="registrarUsuario(event)">


                        <div class="centrar_botones">
                            <button type="submit" class="btn btn-success">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-arrow-right-circle-fill" viewBox="0 0 16 16">
                                    <path
                                        d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0M4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5z" />
                                </svg>
                                Enviar
                            </button>

                            <button type="reset" class="btn btn-danger">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-backspace-fill" viewBox="0 0 16 16">
                                    <path
                                        d="M15.683 3a2 2 0 0 0-2-2h-7.08a2 2 0 0 0-1.519.698L.241 7.35a1 1 0 0 0 0 1.302l4.843 5.65A2 2 0 0 0 6.603 15h7.08a2 2 0 0 0 2-2zM5.829 5.854a.5.5 0 1 1 .707-.708l2.147 2.147 2.146-2.147a.5.5 0 1 1 .707.708L9.39 8l2.146 2.146a.5.5 0 0 1-.707.708L8.683 8.707l-2.147 2.147a.5.5 0 0 1-.707-.708L7.976 8z" />
                                </svg>
                                Borrar
                            </button>
                        </div>
                    </form>
                    <div class="centrar_link">
                        <a href="./index"><i class="bi bi-arrow-left-circle"></i>Atras</a>
                    </div>
            </div>
            </form>
            <?php
            if ($_SERVER['REQUEST_METHOD'] === "POST") {
                $nombre = $_POST['nombre'];
                $apellido = $_POST['apellido'];
                $cedula = $_POST['cedula'];
                $contraseña = $_POST['contraseña'];
                $fecha = $_POST['fecha'];


                if (empty($nombre) or empty($apellido) or empty($cedula) or empty($contraseña) or empty($fecha)) {
                    echo '<div class="alert alert-warning" role="alert">
        Campos Vacios   
        </div>';
                } elseif (is_numeric($nombre) or is_numeric($apellido)) {
                    echo '<div class="alert alert-danger" role="alert">
        Nombre o Apellido numerico 
        </div>';
                } else {

                    $archivo = "usuarios.json";
                    if (!file_exists($archivo)) {
                        file_put_contents($archivo, json_encode([]));
                    }

                    $usuarios = json_decode(file_get_contents($archivo), true);

                    $usuarios[] = [
                        "nombre" => $nombre,
                        "apellido" => $apellido,
                        "cedula" => $cedula,
                        "contraseña" => $contraseña,
                        "fecha" => $fecha
                    ];

                    file_put_contents($archivo, json_encode($usuarios, JSON_PRETTY_PRINT));

                    echo '<div class="alert alert-success"> Usuario registrado correctamente</div>';
                }
            }



            ?>

            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
                integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
                crossorigin="anonymous"></script>
        </div>
    </div>



</body>

</html>