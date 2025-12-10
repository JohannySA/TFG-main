<?php
session_start();
?>

<html>

    <head>

        <title>Calculadora de Balances Integrada a la Empresa</title>
        <link rel="stylesheet" href="caracteristicas.css">
        <meta charset="UTF-8">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

        <script>

            function login(){
                window.location.href = "login.html"
            }
            function signup(){
                window.location.href = "signup.html"
            }

            
        </script>
        
    </head>

    <body>

        <!--  HEADER PRINCIPAL  -->
        <header class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-4 border-bottom">
            <a href="main.php" class="d-flex align-items-center col-md-3 mb-2 mb-md-0 text-dark text-decoration-none">
                <svg class="bi me-2" width="40" height="32" role="img" aria-label="Bootstrap"><use xlink:href="#bootstrap"></use></svg>
            </a>
            <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0">
                <li><a href="main.php" class="nav-link px-2 link-secondary">Home</a></li>
                <li><a href="caracteristicas.php" class="nav-link px-2 link-dark">Características</a></li>
                <li><a href="planesPago.php" class="nav-link px-2 link-dark">Planes de pago</a></li>
                <li><a href="FAQs.php" class="nav-link px-2 link-dark">FAQs</a></li>
                <li><a href="sobreNosotros.php" class="nav-link px-2 link-dark">Sobre nosotros</a></li>
            </ul>
            <div class="col-md-3 text-end">
                <?php if(isset($_SESSION['usuario'])): ?>
                    <span class="me-3">Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?></span>
                    <form style="display:inline;" action="logout.php" method="POST">
                        <button type="submit" class="btn btn-outline-danger">Cerrar sesión</button>
                    </form>
                <?php else: ?>
                    <button type="button" id="login" class="btn btn-outline-primary me-2" onclick="window.location.href='login.html'">Inicia Sesión</button>
                    <button type="button" id="iniciar" class="btn btn-primary me-2" onclick="window.location.href='signup.html'">Regístrate</button>
                <?php endif; ?>
            </div>
        </header>

        <section class="py-5">
            <div class="container">
                <h2 class="text-center mb-5">¿Por qué elegirnos a nosotros?</h2>
                <div class="row g-4">

                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-chart-line fa-3x mb-3 text-primary"></i>
                                <h5 class="card-title">Resultados precisos</h5>
                                <p class="card-text">Nuestros cálculos están medidos con las fórmulas más precisas para ofrecer una experiencia precisa</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-lock fa-3x mb-3 text-primary"></i>
                                <h5 class="card-title">Seguridad en los pagos</h5>
                                <p class="card-text">Todos los pagosn se realizan de forma rápida, inmediata y efectiva para asegurar tu comodidad</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-mobile-alt fa-3x mb-3 text-primary"></i>
                                <h5 class="card-title">Seguimiento móvil</h5>
                                <p class="card-text">Incluso fuera de tu ámbito laboral, podrás seguir revisando las estadísticas de forma portátil con tu teléfono</p>
                            </div>
                        </div>
                    </div>

                    <div class="col md-2">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-3x mb-3 text-primary"></i>
                                <h5 class="card-title">Fácil uso</h5>
                                <p class="card-text">Con nuestro sistema simple de uso, cualquier persona poco especializada será capaz de interpretar los resultados</p>
                            </div>
                        </div>
                    </div>

                    <div class="col md-2">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <i class="fas fa-file-export fa-3x mb-3 text-primary"></i>
                                <h5 class="card-title">Seguimiento personalizado</h5>
                                <p class="card-text">Accediendo a un consejero de nuestros estadísticos a nuestra disposición, podras adquirir el consejo de un profesional para ayudarte en tus consultas</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </body>

    <footer class="text-center text-white" style="background: linear-gradient(90deg, #343a40, #495057);">
        <div class="container pt-5">
            <section class="mb-5">
                <div class="row d-flex justify-content-center">
                    <div class="col-md-2"><a href="main.php" class="text-white">Home</a></div>
                    <div class="col-md-2"><a href="sobreNosotros.php" class="text-white">Sobre Nosotros</a></div>
                    <div class="col-md-2"><a href="planesPago.php" class="text-white">Planes de pago</a></div>
                    <div class="col-md-2"><a href="FAQs.php" class="text-white">FAQs</a></div>
                    <div class="col-md-2"><a href="contactanos.php" class="text-white">Contáctanos</a></div>
                </div>
            </section>
            <hr class="my-5" />
            <section class="mb-5">
                <div class="row d-flex justify-content-center">
                    <div class="col-lg-8">
                        <p>
                            Simplifique la gestión de su balance financiero con nuestra herramienta integrada. 
                            Obtenga análisis precisos y en tiempo real para tomar decisiones informadas.
                        </p>
                    </div>
                </div>
            </section>
            <section class="social-icons mb-5">
                <a href="#" class="text-white me-4"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="text-white me-4"><i class="fab fa-twitter"></i></a>
                <a href="#" class="text-white me-4"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white me-4"><i class="fab fa-linkedin"></i></a>
                <a href="#" class="text-white me-4"><i class="fab fa-github"></i></a>
            </section>
        </div>
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
            © 2025 Balance Calculator. Todos los derechos reservados.
        </div>
    </footer>

</html>