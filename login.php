<?php
// Header starts session
include_once("header.php");
?>

<main class="flex-grow-1 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="text-center mb-4">
                    <h1 class="h3 brand text-primary">Mi App</h1>
                    <p class="text-muted">Accede a tu cuenta</p>
                </div>
                <div class="card shadow-lg border-0">
                    <div class="card-body p-4">

                        <?php if(!empty($_GET['logout'])): ?>
                            <div class="alert alert-success">Has cerrado sesión correctamente.</div>
                        <?php endif; ?>

                        <?php if(!empty($_GET['error'])): ?>
                            <div class="alert alert-danger">Usuario o contraseña incorrectos.</div>
                        <?php endif; ?>

                        <form action="validad.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Usuario</label>
                                <input type="text" class="form-control" name="usuario" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>

                            <button class="btn btn-primary w-100" type="submit">Ingresar</button>
                        </form>

                    </div>
                </div>
                <p class="text-center text-muted mt-3 small">© Mi App - <?php echo date('Y'); ?></p>
            </div>
        </div>
    </div>
</main>

<?php include_once("footer.php"); ?>
