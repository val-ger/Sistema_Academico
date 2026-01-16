<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../index.php"); exit(); }
include "header.php"; 
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg" style="border-radius: 25px;">
                <div class="card-body p-5">
                    <h3 class="text-center fw-bold mb-4" style="color: #0046ad;">Registrar Docente</h3>
                    <form action="../controllers/DocenteController.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3"><input type="text" name="nombre" class="form-control rounded-pill bg-light border-0" placeholder="Nombres" required></div>
                            <div class="col-md-6 mb-3"><input type="text" name="apellido" class="form-control rounded-pill bg-light border-0" placeholder="Apellidos" required></div>
                        </div>
                        <div class="mb-3"><input type="text" name="dni" class="form-control rounded-pill bg-light border-0" placeholder="DNI (8 dígitos)" required></div>
                        <div class="mb-3"><input type="text" name="especialidad" class="form-control rounded-pill bg-light border-0" placeholder="Especialidad (Ej: Programación)" required></div>
                        <div class="mb-3"><input type="email" name="correo" class="form-control rounded-pill bg-light border-0" placeholder="Correo Electrónico" required></div>
                        
                        <button type="submit" name="btn_guardar" class="btn btn-primary w-100 rounded-pill py-2 mt-3">Guardar Docente</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>