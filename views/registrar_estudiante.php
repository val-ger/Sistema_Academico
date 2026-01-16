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
                    <h3 class="text-center fw-bold mb-4" style="color: #0046ad;">Nuevo Registro</h3>
                    <form action="../controllers/EstudianteController.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nombres</label>
                            <input type="text" name="nombre" class="form-control rounded-pill border-light bg-light" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Apellidos</label>
                            <input type="text" name="apellido" class="form-control rounded-pill border-light bg-light" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">DNI</label>
                            <input type="text" name="dni" class="form-control rounded-pill border-light bg-light" required>
                        </div>
                        <button type="submit" name="btn_guardar" class="btn btn-primary w-100 rounded-pill py-2 mt-3 shadow-sm">
                            Guardar en el Sistema
                        </button>
                        <a href="listar_estudiantes.php" class="btn btn-link w-100 text-muted mt-2">Volver a la lista</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>