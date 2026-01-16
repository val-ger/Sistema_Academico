<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../index.php"); exit(); }

require_once("../config/Conexion.php");
require_once("../models/Matricula.php");

$con = new Conexion();
$pdo = $con->conectar();
$modelo = new Matricula($pdo); 
$matriculas = $modelo->listarMatriculas();

include "header.php"; 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold" style="color: #0046ad;">Matrículas Registradas</h2>
                <a href="registrar_matricula.php" class="btn btn-primary rounded-pill shadow-sm">
                    <i class="bi bi-plus-circle me-2"></i>Nueva Matrícula
                </a>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th class="p-3">ID</th>
                            <th>Estudiante</th>
                            <th>Carrera / Curso</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($matriculas)): ?>
                            <tr><td colspan="4" class="py-5 text-muted">No hay matrículas registradas actualmente.</td></tr>
                        <?php else: ?>
                            <?php foreach($matriculas as $m): ?>
                            <tr>
                                <td class="fw-bold">#<?php echo $m['id']; ?></td>
                                <td class="text-capitalize">
                                    <?php echo htmlspecialchars($m['nombre'] . " " . $m['apellido']); ?>
                                </td>
                                <td>
                                    <span class="badge rounded-pill bg-info-subtle text-info border border-info px-3">
                                        <?php echo htmlspecialchars($m['nombre_curso']); ?>
                                    </span>
                                </td>
                                <td><span class="badge bg-success">Activo</span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-center mt-4">
                <a href="dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="bi bi-house-door me-2"></i>Volver al Panel
                </a>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>