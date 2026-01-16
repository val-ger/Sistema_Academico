<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../index.php"); exit(); }

require_once("../config/Conexion.php");
require_once("../models/Estudiante.php");
require_once("../models/Curso.php");

$con = new Conexion();
$pdo = $con->conectar();

// Necesitamos listar alumnos y cursos para los select
$modeloEst = new Estudiante($pdo);
$alumnos = $modeloEst->listarEstudiantes();

$modeloCur = new Curso($pdo);
$cursos = $modeloCur->listarCursos();

include "header.php"; 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg" style="border-radius: 25px;">
                <div class="card-body p-5">
                    <h3 class="text-center fw-bold mb-4" style="color: #0046ad;">Nueva Matrícula</h3>
                    <form action="../controllers/MatriculaController.php" method="POST">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Seleccionar Alumno</label>
                            <select name="estudiante_id" class="form-select rounded-pill bg-light border-0" required>
                                <option value="">--- Seleccione Alumno ---</option>
                                <?php foreach($alumnos as $al): ?>
                                    <option value="<?php echo $al['id']; ?>">
                                        <?php echo $al['apellido'] . ", " . $al['nombre']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Seleccionar Carrera / Curso</label>
                            <select name="curso_id" class="form-select rounded-pill bg-light border-0" required>
                                <option value="">--- Seleccione Curso ---</option>
                                <?php foreach($cursos as $cu): ?>
                                    <option value="<?php echo $cu['id']; ?>">
                                        <?php echo $cu['nombre_curso'] . " (" . $cu['grado'] . ")"; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <button type="submit" name="btn_registrar_matricula" class="btn btn-primary w-100 rounded-pill py-2 mt-3 shadow">
                            Confirmar Matrícula
                        </button>
                        <a href="matriculas.php" class="btn btn-link w-100 text-muted mt-2">Volver</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>