<?php
if (session_status() == PHP_SESSION_NONE) session_start();

if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit;
}

include_once("conexion.php");

$sql = "SELECT id, nombre, usuario FROM usuarios ORDER BY nombre ASC";
$resultado = $conexion->query($sql);

include_once("header.php");
?>

<main class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0">Listado de Usuarios</h2>
                <div class="input-group w-50">
                    <span class="input-group-text bg-white"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
  <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.415l-3.85-3.85zm-5.442 1.11a5 5 0 1 1 0-10 5 5 0 0 1 0 10z"/>
</svg></span>
                    <input id="search" type="text" class="form-control" placeholder="Buscar por nombre o usuario">
                </div>
            </div>

            <?php if(!$resultado){ ?>
                <div class="alert alert-danger">Error en la consulta: <?= htmlspecialchars($conexion->error) ?></div>
            <?php } else { ?>

            <div class="table-responsive shadow-sm bg-white rounded">
                <table id="usersTable" class="table table-striped table-hover table-sm mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th>Nombre</th>
                            <th>Usuario</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while($fila = $resultado->fetch_assoc()){ ?>
                        <tr>
                            <td><?= htmlspecialchars($fila['id']); ?></td>
                            <td><?= htmlspecialchars($fila['nombre']); ?></td>
                            <td><?= htmlspecialchars($fila['usuario']); ?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>

            <?php } ?>
        </div>
    </div>
</main>

<script>
// Búsqueda cliente: filtra por nombre o usuario
document.getElementById('search').addEventListener('input', function(e){
    const q = e.target.value.toLowerCase().trim();
    const rows = document.querySelectorAll('#usersTable tbody tr');
    rows.forEach(r => {
        const name = r.children[1].textContent.toLowerCase();
        const user = r.children[2].textContent.toLowerCase();
        r.style.display = (name.includes(q) || user.includes(q)) ? '' : 'none';
    });
});
</script>

<?php include_once("footer.php"); ?>
