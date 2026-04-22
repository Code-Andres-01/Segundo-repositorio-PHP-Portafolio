<!DOCTYPE html>
<html lang="es">

<head>
    <!-- Metadatos -->
    <meta charset="UTF-8">
    <meta name="author" content="Andres Marquez">
    <meta name="description" content="Portafolio de desarrollo web de Andres Marquez">
    <meta name="keywords" content="HTML, CSS, Javascript, C, CPP, Python">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- titulo -->
    <title>Andres M | Desarrollador</title>
    <!-- Favicon -->
     <link rel="icon" type="image/x-icon" href="imgs/logo.svg">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- Iconos de bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- CSS -->
    <link href="stylesheet.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+NL:wght@100..400&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Barra de navegacion -->
    <nav class="navbar navbar-expand-md">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-toggler" aria-controls="navbar-toggler" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
          <div class="collapse navbar-collapse" id="navbar-toggler">
            <a class="navbar-brand" href="#">
                <img src="imgs/logo.svg" width="70" alt="Icon">
            </a>
            <ul class="navbar-nav d-flex justify-content-center align-items-center">
              <li class="nav-item">
                <a class="nav-link active" href="#sobre-mi">Sobre mi</a>
          </li>
              <li class="nav-item">
                <a class="nav-link active" href="#proyectos">Proyectos</a>
          </li>
              <li class="nav-item">
                <a class="nav-link active" href="#testimonios">Testimonios</a>
          </li>
          </li>
              <li class="nav-item">
                <a class="nav-link active" href="#contacto">Contacto</a>
          </li>
        </ul>
      </div>
    </div>
    </nav>

    <!-- Seccion Hero -->
    <section class="hero align-items-stretch">
        <div class="hero-principal d-flex flex-column justify-content-center align-items-center">
            <img class="hero-perfil rounded-circle" src="imgs/AndresM.png" alt="Foto de Andres Marquez">
            <h1>Hola, soy Andres Marquez</h1>
            <h2>Desarrollo sitios web y programas</h2>
        </div>
        <div class="hero-inferior">
            <img class="hero-inferior-imagen img-fluid" src="imgs/Machine-hero.svg" alt="Monitor, laptop y logos">
        </div>
    </section>

    <!-- Seccion Sobre mi -->
    <section id="sobre-mi" class="sobre-mi seccion-oscura">
        <div class="contenedor">
            <h2 class="seccion-titulo texto-blanco">Conoce a Andres Marquez</h2>
            <p class="seccion-texto">Aspirante a ingeniero, cuya vida ha estado siempre junto a la tecnologia. Con interes de entender el como y el porque de muchas cosas y mejorar como individuo. Espero un día llegar a ser de los mejores.</p>
        </div>
    </section>

    <!-- Seccion experiencia -->
    <section class="experiencia seccion-clara">
        <div class="container text-center">
            <div class="row">
                <!-- desarrollo web -->
                <div class="columna col-12 col-md-4">
                    <i class="bi bi-wifi"></i>
                    <p class="experiencia-titulo">Desarrollo Web</p>
                    <p>Habilidades de desarrollo web que busco mejorar, pero actualmente a pesar de ser basicas suelen cumplir con las asignaciones que mi institución enseña.</p>
                    <div class="badges-contenedor">
                        <span class="badge text-bg-primary">HTML</span>
                        <span class="badge text-bg-primary">CSS</span>
                        <span class="badge text-bg-primary">Javascript</span>
                    </div>
                </div>
                <!-- Programador -->
                <div class="columna col-12 col-md-4">
                    <i class="bi bi-laptop"></i>
                    <p class="experiencia-titulo">Programador</p>
                    <p>Conocimiento y habilidad en lenguajes de programación que se sostienen por una buena logica de programación que he pulido durante mi vida.</p>
                    <div class="badges-contenedor">
                        <span class="badge text-bg-primary">C</span>
                        <span class="badge text-bg-primary">C++</span>
                        <span class="badge text-bg-primary">Python</span>
                    </div>
                </div>
                <!-- Estudiante -->
                <div class="columna col-12 col-md-4">
                    <i class="bi bi-journal"></i>
                    <p class="experiencia-titulo">Estudiante</p>
                    <p>Estudiante de Ingenieria informatica en la UPT Bolívar actualmente, busco mantenerme estudiando y aprendiendo, de modo que suelo aprovechar los cursos y talleres que llegan.</p>
                    <div class="badges-contenedor">
                        <span class="badge text-bg-primary">Bachiller</span>
                        <span class="badge text-bg-primary">DevOps</span>
                        <span class="badge text-bg-primary">Ingenieria</span>
                    </div>
                </div>
        </div>
    </section>
    
    <!-- Seccion proyectos -->
     <section id="proyectos" class="proyectos seccion-clara d-flex flex-column">
        <h2 class="seccion-titulo texto-negro">Mis proyectos</h2>
        <h3 class="seccion-descripcion">Proyectos creados por mi.</h3>
        <!-- Galeria de proyectos -->
        <div class="container text-center proyectos-contenedor">
            <div class="row">
                <!-- Proyecto 1 -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="proyecto">
                            <img src="imgs/Proyecto1.png" alt="Portafolio web">
                            <div class="overlay">
                                <p>Portafolio Web</p>
                                <div class="iconos-contenedor">
                                    <a href="https://github.com" target="_blank" rel="noopener noreferrer">
                                        <i class="bi bi-github"></i>
                                    </a>
                                    <a href="https://github.com" target="_blank" rel="noopener noreferrer">
                                        <i class="bi bi-laptop"></i>
                                    </a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Proyecto 2 -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="proyecto">
                            <img src="imgs/blank.svg" alt="Proyecto 1">
                            <div class="overlay">
                                <p>Proximamente.</p>
                                
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
     </section>

    <!-- Testimonio -->
     <section id="testimonios" class="testimonios seccion-clara">
        <h2 class="seccion-clara">Testimonios</h2>
        <h3 class="seccion-descripcion">Estos son algunos testimonios acerca de mi.</h3>
        <!-- Carrusel -->
        <div id="testimoniosCarrusel" class="carousel slide">
            <div class="carousel-inner">
              <div class="carousel-item active">
                <div class="container">
                    <img class="testimonio-imagen rounded-circle" src="imgs/Test. Anonimo.svg" alt="Testigo">
                    <p class="testimonio-texto">Es muy bueno, nos ayuda en las clases de algoritmica y programación, ademas en todo lo que puede llegar a ayudar.</p>
                    <div class="testimonio-info">
                        <p class="cliente">Compañero Anonimo</p>
                        <p class="cargo">Estudiante de la universidad UPT</p>
                    </div>
                </div>
              </div>
              <div class="carousel-item">
                <div class="container">
                    <img class="testimonio-imagen rounded-circle" src="imgs/Test. Anonimo.svg" alt="Testigo pendiente">
                    <p class="testimonio-texto">Se estan buscando mas testigos.</p>
                    <div class="testimonio-info">
                        <p class="cliente">Aun no disponible.</p>
                        <p class="cargo">...</p>
                    </div>
                </div>
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#testimoniosCarrusel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimoniosCarrusel" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
        </div>
     </section>

    <!-- Contacto -->
     <section id="contacto" class="contacto seccion-oscura">
        <div class="container">
            <div class="container text-center rectangulo d-flex justify-content-evenly">
                <div class="row">
                    <div class="col-12 col-md-4 seccion-titulo">
                        Hablemos
                    </div>
                    <div class="col-12 col-md-4 descripcion">
                        Contactame para que trabajemos juntos
                    </div>
                    <div class="col-12 col-md-4">
                        <?php if (isset($_GET['enviado']) && $_GET['enviado'] == 1): ?>
                            <div class="alert alert-success">¡Mensaje guardado con éxito!</div>
                            <?php endif; ?>
                            
                            <?php if (isset($_GET['enviado']) && $_GET['enviado'] == 0): ?>
                                <div class="alert alert-danger">Hubo un error, intenta de nuevo.</div>
                                <?php endif; ?>
                                <form action="enviar.php" method="POST">

                                </form>
                            </div>
                    <div class="col-12 col-md-4">
                        <form action="enviar.php" method="POST">
                        <input type="text" name="nombre" placeholder="Tu nombre" required class="form-control mb-2">
                        <input type="email" name="correo" placeholder="Tu email" required class="form-control mb-2">
                        <textarea name="mensaje" placeholder="Tu mensaje" required class="form-control mb-2"></textarea>
                        
                        <button type="submit" class="btn btn-primary">
                            Enviar Mensaje
                            <i class="bi bi-envelope-check-fill"></i>
                        </button>
                    </form>
                    </div>
                </div>
            </div>
        </div>
     </section>

    <!-- Pie de pagina (footer) -->
     <footer class="seccion-oscura d-flex flex-column align-items-center justify-content-center">
        <a href="#"><img class="footer-logo" src="imgs/logo.svg" alt="Logo del Portafolio"></a>
        <p class="footer-texto text-center">Aprendo y mejoro cada día.<br> ¿Algo en que ayudarte?</p>
        <div class="iconos-redes-sociales d-flex flex-wrap align-items-center justify-content-center">
            <a href="https://x.com/pragmaprimeX" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-twitter-x"></i>
            </a>
            <a href="https://github.com/Code-Andres-01" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-github"></i>
            </a>
            <a href="mailto:andreseduardojosemarquez@gmail.com" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-envelope"></i>
            </a>
        </div>
        <div class="creado"> Creado por Andres Marquez (2026)</div>
     </footer>

    <!-- Boton hacia arriba -->
    <button type="button" class="btn btn-primary btn-back-to-top" id="btn-back-to-top">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <!-- Boton JS -->
    <script>
    let mybutton = document.getElementById("btn-back-to-top");
    
    // Cuando el usuario hace scroll, se ejecuta la función
    window.onscroll = function () {
        scrollFunction();
    };
    
    function scrollFunction() {
        if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
            mybutton.style.display = "block";
        } else {
            mybutton.style.display = "none";
        }
    }

    // Al hacer clic, sube al inicio de la página
    mybutton.addEventListener("click", function() {
        window.scrollTo({
            top: 0,
            behavior: "smooth" // Desplazamiento suave
            });
        });
        </script>
    </body>

</html>