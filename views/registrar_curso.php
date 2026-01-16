<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../index.php"); exit(); }
include "header.php"; 
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg" style="border-radius: 25px;">
                <div class="card-body p-5">
                    <h3 class="text-center fw-bold mb-4" style="color: #0046ad;">Nuevo Curso</h3>
                    <form action="../controllers/CursoController.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nombre de la Carrera/Curso</label>
                            <input type="text" name="nombre_curso" class="form-control rounded-pill bg-light border-0" placeholder="Ej: Computación I" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Grado o Ciclo</label>
                            <select name="grado" class="form-select rounded-pill bg-light border-0">
                                <option value="I Ciclo">I Ciclo</option>
                                <option value="II Ciclo">II Ciclo</option>
                                <option value="III Ciclo">III Ciclo</option>
                            </select>
                        </div>
                        <button type="submit" name="btn_guardar_curso" class="btn btn-primary w-100 rounded-pill py-2 mt-3">Guardar Curso</button>
                        <a href="listar_cursos.php" class="btn btn-link w-100 text-muted mt-2">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>