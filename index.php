<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISMEM - Instituto María Elena Moyano</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --azul-electrico: #0046ad;
            --azul-oscuro: #002d70;
            --dorado-brillante: #ffcc00;
            --blanco: #ffffff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }

        /* --- NAVBAR --- */
        .navbar {
            transition: all 0.4s ease;
            padding: 20px 0;
        }
        .navbar.scrolled {
            background: var(--azul-electrico) !important;
            padding: 12px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        .navbar-brand { font-weight: 800; font-size: 1.5rem; }
        /* Estilo para el logo en navbar */
        .navbar-brand img { height: 45px; width: auto; margin-right: 10px; }

        /* --- HERO SECTION --- */
        .hero {
            height: 100vh;
            background: linear-gradient(135deg, rgba(0, 70, 173, 0.85) 0%, rgba(0, 20, 50, 0.9) 100%), 
                        url('assets/img/fachada_ismem.jpg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            color: var(--blanco);
        }
        .hero h1 { font-weight: 800; font-size: 4rem; line-height: 1.1; }
        .text-dorado { color: var(--dorado-brillante); }

        /* --- GALERIA --- */
        .galeria-item {
            overflow: hidden;
            border-radius: 15px;
            height: 250px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .galeria-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .galeria-item:hover img {
            transform: scale(1.1);
        }

        /* --- ANIMACIONES REVEAL --- */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.9s ease-out;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* --- BOTONES --- */
        .btn-ismem {
            background: var(--dorado-brillante);
            color: var(--azul-oscuro);
            font-weight: 700;
            border-radius: 50px;
            padding: 12px 35px;
            border: none;
            box-shadow: 0 4px 15px rgba(255, 204, 0, 0.3);
            transition: 0.3s;
        }
        .btn-ismem:hover {
            background: var(--blanco);
            transform: scale(1.05);
            color: var(--azul-electrico);
        }

        /* --- CARDS CARRERAS --- */
        .card-carrera {
            border: none;
            border-radius: 20px;
            transition: 0.3s;
            background: #f8f9fa;
        }
        .card-carrera:hover {
            transform: translateY(-10px);
            background: var(--azul-electrico);
            color: white;
        }
        .card-carrera i { font-size: 3rem; color: var(--azul-electrico); }
        .card-carrera:hover i { color: var(--dorado-brillante); }

        /* --- MODAL LOGIN --- */
        .modal-content { border-radius: 25px; border: none; overflow: hidden; }
        .modal-header { background: var(--azul-electrico); color: white; border: none; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="assets/img/logo_ismem.png" alt="Logo ISMEM">
                <span class="text-dorado">IS</span>MEM
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link px-3" href="#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#nosotros">Nosotros</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#carreras">Carreras</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#galeria">Galería</a></li>
                    <li class="nav-item ms-lg-3">
                        <button class="btn btn-ismem" data-bs-toggle="modal" data-bs-target="#loginModal">CAMPUS VIRTUAL</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header id="inicio" class="hero">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="reveal active">INSTITUTO <br><span class="text-dorado">MARÍA ELENA MOYANO</span></h1>
                    <p class="lead mb-5 reveal active" style="font-size: 1.5rem;">"Somos tu camino al éxito"</p>
                    <div class="d-flex gap-3 reveal active">
                        <a href="#nosotros" class="btn btn-ismem btn-lg">DESCUBRE MÁS</a>
                        <a href="#carreras" class="btn btn-outline-light btn-lg rounded-pill px-4">VER CARRERAS</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section id="nosotros" class="py-5">
        <div class="container py-5">
            <div class="row align-items-center reveal">
                <div class="col-lg-6">
                    <img src="assets/img/clase_ismem.jpg" class="img-fluid rounded-5 shadow-lg" alt="ISMEM">
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <h6 class="text-primary fw-bold text-uppercase">Nuestra Institución</h6>
                    <h2 class="display-5 fw-bold mb-4">Formando los líderes del mañana</h2>
                    <p class="text-muted mb-4">En el ISMEM nos enfocamos en una educación tecnológica de vanguardia, con laboratorios equipados y docentes expertos en la industria.</p>
                    <div class="row g-4">
                        <div class="col-6">
                            <div class="p-3 border-start border-4 border-primary bg-light">
                                <h4 class="fw-bold mb-0">+20</h4>
                                <p class="small mb-0">Años de experiencia</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 border-start border-4 border-warning bg-light">
                                <h4 class="fw-bold mb-0">100%</h4>
                                <p class="small mb-0">Práctico</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="carreras" class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5 reveal">
                <h2 class="fw-bold display-6">Nuestras Carreras Profesionales</h2>
                <div class="mx-auto bg-warning" style="height: 4px; width: 80px;"></div>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-4 reveal">
                    <div class="card card-carrera p-5 shadow-sm">
                        <i class="bi bi-code-slash mb-3"></i>
                        <h4 class="fw-bold">Computación e Informática</h4>
                        <p class="small">Desarrollo de software, web y apps móviles.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="card card-carrera p-5 shadow-sm">
                        <i class="bi bi-palette mb-3"></i>
                        <h4 class="fw-bold">Diseño Gráfico</h4>
                        <p class="small">Creatividad digital y branding profesional.</p>
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="card card-carrera p-5 shadow-sm">
                        <i class="bi bi-calculator mb-3"></i>
                        <h4 class="fw-bold">Contabilidad</h4>
                        <p class="small">Gestión financiera y tributaria empresarial.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="galeria" class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5 reveal">
                <h2 class="fw-bold display-6">Nuestra Infraestructura</h2>
                <div class="mx-auto bg-warning" style="height: 4px; width: 80px;"></div>
            </div>
            <div class="row g-4">
                <div class="col-md-4 reveal">
                    <div class="galeria-item">
                        <img src="assets/img/foto1.jpg" alt="Infraestructura 1">
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="galeria-item">
                        <img src="assets/img/foto2.jpg" alt="Infraestructura 2">
                    </div>
                </div>
                <div class="col-md-4 reveal">
                    <div class="galeria-item">
                        <img src="assets/img/foto3.jpg" alt="Infraestructura 3">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-5 bg-dark text-white border-top border-warning border-4">
        <div class="container text-center">
            <h3 class="fw-bold mb-3">ISMEM</h3>
            <p class="mb-4 text-secondary">"Somos tu camino al éxito"</p>
            <div class="d-flex justify-content-center gap-4 mb-4">
                <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
                <a href="#" class="text-white fs-4"><i class="bi bi-youtube"></i></a>
            </div>
            <p class="small text-secondary mb-0">© 2026 Instituto María Elena Moyano. Todos los derechos reservados.</p>
        </div>
    </footer>

    <div class="modal fade" id="loginModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">ACCESO AL CAMPUS</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-5">
                    <div class="text-center mb-4">
                        <img src="assets/img/logo_ismem.png" alt="Logo Login" style="height: 80px;">
                    </div>
                    <form action="controllers/LoginController.php" method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Usuario</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-person"></i></span>
                                <input type="text" name="user" class="form-control bg-light border-0" placeholder="admin" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0"><i class="bi bi-lock"></i></span>
                                <input type="password" name="pass" class="form-control bg-light border-0" placeholder="123" required>
                            </div>
                        </div>
                        <button type="submit" name="btn_login" class="btn btn-ismem w-100 py-3 mt-2">ENTRAR AHORA</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Efecto Navbar al hacer Scroll
        window.addEventListener("scroll", function() {
            var nav = document.querySelector(".navbar");
            nav.classList.toggle("scrolled", window.scrollY > 50);
        });

        // Animación Reveal
        function reveal() {
            var reveals = document.querySelectorAll(".reveal");
            for (var i = 0; i < reveals.length; i++) {
                var windowHeight = window.innerHeight;
                var elementTop = reveals[i].getBoundingClientRect().top;
                var elementVisible = 100;
                if (elementTop < windowHeight - elementVisible) {
                    reveals[i].classList.add("active");
                }
            }
        }
        window.addEventListener("scroll", reveal);
        reveal(); // Ejecutar al cargar
    </script>
</body>
</html>