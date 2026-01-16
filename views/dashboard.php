<?php
session_start();

// Seguridad: Si no hay sesión, regresa al login
if (!isset($_SESSION['admin'])) {
    header("Location: ../index.php");
    exit();
}

include "header.php"; 
?>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold" style="color: #0046ad;">Bienvenido al Panel de Control</h2>
            <p class="text-muted">Gestión Académica - Instituto María Elena Moyano</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 text-white" style="background: linear-gradient(45deg, #0046ad, #002d70); border-radius: 20px; transition: transform 0.3s;">
                <div class="d-flex align-items-center">
                    <div class="fs-1 me-3"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <h5 class="mb-0">Estudiantes</h5>
                        <p class="mb-0 small">Alumnos</p>
                    </div>
                </div>
                <a href="listar_estudiantes.php" class="stretched-link"></a>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 text-white" style="background: linear-gradient(45deg, #198754, #11663c); border-radius: 20px; transition: transform 0.3s;">
                <div class="d-flex align-items-center">
                    <div class="fs-1 me-3"><i class="bi bi-person-workspace"></i></div>
                    <div>
                        <h5 class="mb-0">Docentes</h5>
                        <p class="mb-0 small">Plana docente</p>
                    </div>
                </div>
                <a href="listar_docentes.php" class="stretched-link"></a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3" style="background-color: #ffc107; border-radius: 20px; transition: transform 0.3s;">
                <div class="d-flex align-items-center text-dark">
                    <div class="fs-1 me-3"><i class="bi bi-journal-bookmark-fill"></i></div>
                    <div>
                        <h5 class="mb-0">Carreras</h5>
                        <p class="mb-0 small">Cursos</p>
                    </div>
                </div>
                <a href="listar_cursos.php" class="stretched-link"></a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 text-white bg-dark" style="border-radius: 20px; transition: transform 0.3s;">
                <div class="d-flex align-items-center">
                    <div class="fs-1 me-3"><i class="bi bi-person-badge-fill"></i></div>
                    <div>
                        <h5 class="mb-0">Matrículas</h5>
                        <p class="mb-0 small">Ingresos</p>
                    </div>
                </div>
                <a href="matriculas.php" class="stretched-link"></a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4" style="border-radius: 15px;">
                <h5 class="fw-bold mb-3"><i class="bi bi-megaphone me-2"></i> Comunicados del Instituto</h5>
                <hr>
                <div class="alert alert-info border-0 shadow-sm" style="border-radius: 10px;">
                    <strong>¡Atención!</strong> El proceso de matrícula extemporánea finaliza este viernes.
                </div>
                <div class="alert alert-light border border-secondary-subtle" style="border-radius: 10px;">
                    Revisión de notas del primer parcial disponible en el sistema.
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 text-center" style="border-radius: 15px;">
                <div class="mb-3">
                    <img src="../assets/img/logo_ismem.png" width="80" alt="Logo" class="mx-auto">
                </div>
                <h6 class="fw-bold mb-1">Administrador ISMEM</h6>
                <p class="small text-muted mb-3">Usuario: <span class="badge bg-light text-dark border"><?php echo $_SESSION['admin']; ?></span></p>
                <hr>
                <a href="../controllers/LogoutController.php" class="btn btn-outline-danger w-100 rounded-pill py-2">
                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
                </a>
            </div>
        </div>
    </div>
</div>

<?php include "footer.php"; ?>