<?php
session_start();
?>

<html>

    <head>

        <title>Calculadora de Balances Integrada a la Empresa</title>
        <link rel="stylesheet" href="sobreNosotros.css">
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

        <section class="py-5 bg-light">
            <div class="container">

                <div class="row mb-5 align-items-center">
                    <div class="col-md-6">
                        <h2 class="mb-3">Nuestro objetivo</h2>
                        <p>Nuestro objetivo principal con la creación de ésta herramienta consiste en la simplificación de uso a la hoa de calcular la situación financiera de una empresa, usualmente las PYMEs, ya que no suelen ser capaces de costearse un servicio de contabilidad para sus negocios</p>
                    </div>
                    <div class="col-md-6 text-center">
                        <i class="fas fa-bullseye fa-5x text-primary"></i>
                    </div>
                </div>

                <div class="row mb-5 align-items-center flex-md-row-reverse">
                    <div class="col-md-6">
                        <h2 class="mb-3">Nuestra Historia</h2>
                        <p>Fundado en 2025, y con un equipo diminuto a sus espaldas, nos comprometimos desde el principio en brindar una experiencia enriquecedora a aquellas persona con el objetivo de querer mejorar su rendimiento como empresa</p>
                    </div>
                    <div class="col-md-6 text-center">
                        <i class="fas fa-history fa-5x text-primary"></i>
                    </div>
                </div>

                <div class="row mb-5 align-items-center">
                    <div class="col-md-6">
                        <h2 class="mb-3">Nuestro equipo</h2>
                        <p>Aunque pocos, con un equipo reducido nos hemos permitido optimizar nuestros recursos para asi ofrecer la mejor experiencia, siendo estas nuestras caras mas conocidas:</p>
                    </div>
                    <div class="col-md-6 text-center">
                        <i class="fas fa-users fa-5x text-primary"></i>
                    </div>
                </div>
            </div>
        </section>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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