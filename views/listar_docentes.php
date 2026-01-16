<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../index.php"); 
    exit(); 
}

require_once("../config/Conexion.php");
require_once("../models/Docente.php");

$con = new Conexion();
$pdo = $con->conectar();
$modelo = new Docente($pdo);
$docentes = $modelo->listarDocentes();

include "header.php"; 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <a href="dashboard.php" class="btn btn-sm btn-outline-secondary rounded-pill mb-2">
                        <i class="bi bi-arrow-left me-1"></i> Volver al Panel
                    </a>
                    <h2 class="fw-bold mb-0" style="color: #0046ad;">Plana Docente</h2>
                </div>
                <a href="registrar_docente.php" class="btn btn-primary rounded-pill px-4 shadow-sm">
                    <i class="bi bi-person-plus-fill me-2"></i>Nuevo Docente
                </a>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="text-white" style="background-color: #0046ad;">
                            <tr>
                                <th class="p-3 text-center">DNI</th>
                                <th>Nombres y Apellidos</th>
                                <th>Especialidad</th>
                                <th>Correo Electrónico</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($docentes)): ?>
                                <tr>
                                    <td colspan="5" class="py-5 text-center text-muted">
                                        <i class="bi bi-info-circle me-2"></i> No hay docentes registrados en el sistema.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($docentes as $d): ?>
                                <tr>
                                    <td class="p-3 fw-bold text-center"><?php echo htmlspecialchars($d['dni']); ?></td>
                                    <td class="text-capitalize">
                                        <?php echo htmlspecialchars($d['apellido'] . ", " . $d['nombre']); ?>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success px-3">
                                            <?php echo htmlspecialchars($d['especialidad']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="mailto:<?php echo $d['correo']; ?>" class="text-decoration-none text-dark">
                                            <i class="bi bi-envelope-at me-1 text-muted"></i>
                                            <?php echo htmlspecialchars($d['correo']); ?>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm rounded-pill bg-light p-1">
                                            <button class="btn btn-sm btn-light text-primary rounded-circle me-1" title="Editar">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="btn btn-sm btn-light text-danger rounded-circle" title="Eliminar">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-between align-items-center small text-muted">
                <p class="mb-0">Mostrando <?php echo count($docentes); ?> docentes activos.</p>
                <p class="mb-0">ISMEM &copy; 2026</p>
            </div>

        </div>
    </div>
</div>

<?php include "footer.php"; ?>