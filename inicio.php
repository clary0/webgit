<?php
if (session_status() == PHP_SESSION_NONE) session_start();

if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit;
}

include_once("header.php");
?>

<main class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="card-title">Bienvenido, <?php echo htmlspecialchars($_SESSION["usuario"]); ?></h3>
                    <p class="card-text">Accede a las secciones disponibles desde la barra superior o usa los botones rápidos.</p>
                    <a href="usuarios.php" class="btn btn-primary">Ver usuarios</a>
                    <a href="logout.php" class="btn btn-outline-danger ms-2">Cerrar sesión</a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include_once("footer.php"); ?>