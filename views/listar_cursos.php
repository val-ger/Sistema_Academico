<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../index.php"); exit(); }

require_once("../config/Conexion.php");
require_once("../models/Curso.php");

$con = new Conexion();
$pdo = $con->conectar();
$modelo = new Curso($pdo);
$cursos = $modelo->listarCursos();

include "header.php"; 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <a href="dashboard.php" class="btn btn-sm btn-outline-secondary rounded-pill mb-2">
                        <i class="bi bi-arrow-left"></i> Volver al Panel
                    </a>
                    <h2 class="fw-bold mb-0" style="color: #0046ad;">Listado de Cursos / Carreras</h2>
                </div>
                <a href="registrar_curso.php" class="btn btn-success rounded-pill px-4 shadow-sm">
                    <i class="bi bi-plus-circle me-2"></i>Nuevo Curso
                </a>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="text-white" style="background-color: #0046ad;">
                                <tr>
                                    <th class="p-3 text-center">ID</th>
                                    <th>Nombre del Curso</th>
                                    <th>Grado / Nivel</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($cursos)): ?>
                                    <tr><td colspan="4" class="text-center py-5 text-muted">No hay cursos registrados.</td></tr>
                                <?php else: ?>
                                    <?php foreach($cursos as $c): ?>
                                    <tr>
                                        <td class="p-3 text-center fw-bold text-primary">#<?php echo $c['id']; ?></td>
                                        <td><?php echo htmlspecialchars($c['nombre_curso']); ?></td>
                                        <td><span class="badge rounded-pill bg-light text-dark border"><?php echo htmlspecialchars($c['grado']); ?></span></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-light text-primary rounded-circle"><i class="bi bi-pencil"></i></button>
                                            <button class="btn btn-sm btn-light text-danger rounded-circle"><i class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include "footer.php"; ?>