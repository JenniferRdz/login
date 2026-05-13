<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control - Sistema Redes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Sistema Redes Inalámbricas</a>
            <div class="d-flex text-white align-items-center">
                <span class="me-3">Bienvenido, <strong><?php echo $_SESSION['user_name']; ?></strong></span>
                <a href="logout.php" class="btn btn-sm btn-outline-danger">Cerrar Sesión</a>
            </div>
        </div>
    </nav>
</body>

</html>