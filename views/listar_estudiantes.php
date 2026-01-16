<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

require_once("../config/Conexion.php");
require_once("../models/Estudiante.php");

$con = new Conexion();
$pdo = $con->conectar();
$modelo = new Estudiante($pdo);
$alumnos = $modelo->listarEstudiantes();

include "header.php"; 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10"> <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <a href="dashboard.php" class="btn btn-sm btn-outline-secondary rounded-pill mb-2">
                        <i class="bi bi-arrow-left"></i> Volver al Panel
                    </a>
                    <h2 class="fw-bold mb-0" style="color: #0046ad;">Listado de Estudiantes</h2>
                </div>
                <a href="registrar_estudiante.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
                    <i class="bi bi-person-plus-fill me-2"></i>Nuevo Alumno
                </a>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="text-white" style="background-color: #0046ad;">
                                <tr>
                                    <th class="p-3 text-center" style="width: 10%;">ID</th>
                                    <th style="width: 25%;">Nombre</th>
                                    <th style="width: 25%;">Apellido</th>
                                    <th style="width: 20%;">DNI</th>
                                    <th class="text-center" style="width: 20%;">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($alumnos)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            No hay registros encontrados.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($alumnos as $a): ?>
                                    <tr>
                                        <td class="p-3 text-center fw-bold text-primary">#<?php echo $a['id']; ?></td>
                                        <td><?php echo htmlspecialchars($a['nombre']); ?></td>
                                        <td><?php echo htmlspecialchars($a['apellido']); ?></td>
                                        <td><?php echo htmlspecialchars($a['dni']); ?></td>
                                        <td class="text-center">
                                            <div class="btn-group">
                                                <button class="btn btn-sm btn-light text-primary rounded-circle me-1"><i class="bi bi-pencil-square"></i></button>
                                                <button class="btn btn-sm btn-light text-danger rounded-circle"><i class="bi bi-trash-fill"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-3 d-flex justify-content-between align-items-center px-2">
                <p class="text-muted small mb-0">Mostrando <?php echo count($alumnos); ?> estudiantes en total</p>
                <p class="text-muted small mb-0">Instituto María Elena Moyano</p>
            </div>

        </div>
    </div>
</div>

<?php include "footer.php"; ?>