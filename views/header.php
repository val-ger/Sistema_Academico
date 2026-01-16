<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Campus ISMEM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root { --azul-electrico: #0046ad; --dorado-brillante: #ffcc00; }
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
        .navbar-ismem { background-color: var(--azul-electrico); box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .nav-link:hover { color: var(--dorado-brillante) !important; transition: 0.3s; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-ismem py-3">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php">
            <img src="../assets/img/logo_ismem.png" alt="Logo" height="40" class="me-2">
            CAMPUS ISMEM
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link text-white fw-semibold me-2" href="dashboard.php">
                        <i class="bi bi-house-door-fill me-1"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="listar_estudiantes.php">Alumnos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="listar_docentes.php">Docentes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="listar_cursos.php">Carreras</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="matriculas.php">Matrículas</a>
                </li>
                <li class="nav-item ms-lg-3">
                    <a class="btn btn-sm btn-outline-light rounded-pill px-3" href="../controllers/LogoutController.php">
                        Salir
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>