<?php
session_start();
if (!isset($_SESSION['Usuario'])) {
  header("Location:/acceso/index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/estilos/style_dashboard.css">
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
    <div class="container-fluid">
       <a class="navbar-brand fw-bold" href="#">
  Bienvenido, <?php echo htmlspecialchars($_SESSION['Usuario']); ?>
</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="./perfil.php">Perfil/</a></li>
                    <li class="nav-item"><a class="nav-link" href="./configuracion.php">Configuración/</a></li>
                    <li class="nav-item"><a class="nav-link" href="./mapa_navegacion.php">Mapa de navegación/</a></li>
                    <li class="nav-item"><a class="nav-link" href="./facturacion.php">Facturacion/</a></li>
                    <li class="nav-item"><a class="nav-link" href="./clientes.php">Clientes/</a></li>
                    <li class="nav-item"><a class="nav-link" href="./reportes.php">Reportes/</a></li>
                    <li class="nav-item"><a class="nav-link" href="./productos.php">Productos/</a></li>
            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#exampleModal">Cerrar Sesión</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container_header navbar-light bg-light">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb m-0 p-2">
        <li class="breadcrumb-item"><a href="/dashboard.php">Dashboard</a></li>
      </ol>
    </nav>
  </div>

  <!-- Contenido principal -->
  <section class="container my-5">
    <div class="row align-items-center text-center">

      <!-- Card izquierda -->
      <div class="col-12 col-md-4 mb-4 mb-md-0">
        <div class="card">
          <img src="/img/facturacion_electronica.jpg" class="card-img-top" alt="img">
          <div class="card-body">
            <h5 class="card-title">Card Izquierda</h5>
            <p class="card-text">Texto de la card izquierda.</p>
          </div>
        </div>
      </div>

      <!-- Texto central -->
      <div class="col-12 col-md-4">
        <h2 class="fw-bold">TEXTO CENTRAL</h2>
        <p>Este es el texto en la mitad, explicando algo importante.</p>
      </div>

      <!-- Card derecha -->
      <div class="col-12 col-md-4 mt-4 mt-md-0">
        <div class="card">
          <img src="/img/facturacion_electronica.jpg" class="card-img-top" alt="img">
          <div class="card-body">
            <h5 class="card-title">Card Derecha</h5>
            <p class="card-text">Texto de la card derecha.</p>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Modal -->
  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Cerrar Sesión</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          ¿Está seguro de cerrar la sesión?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <a href="./cerrar_sesion.php" class="btn btn-primary">Cerrar</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
                setTimeout(() => {
                    alert("Ingresar nuevamente");
                }, 180000);
            </script>
</body>

</html>