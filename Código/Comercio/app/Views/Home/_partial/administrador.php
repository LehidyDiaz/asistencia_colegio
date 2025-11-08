<?php
$usuario = $_SESSION['usuario'];
require_once '../../Models/Trabajadores.php';

$dataUser = Trabajadores::getAllByUser($usuario);

$nombres = $dataUser['nombres'];
$apellidoPaterno = $dataUser['apellido_paterno'];
$apellidoMaterno = $dataUser['apellido_materno'];

require_once '../../Models/Docentes.php';

$docentes = Docentes::getAll();

// URL de la API
$apiUrl = "https://frasedeldia.azurewebsites.net/api/phrase";
?>

<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <?php include "../_shared/sidebar-admin.php"; ?>

        <main class="container-fluid home">
            <section class="home-titulo d-flex justify-content-center align-items-center flex-wrap">
                <article>
                    <h3 class="text-center responsive-text" style="font-size: 24px;">ÁREA DE ADMINISTRACIÓN</h3>
                </article>
            </section>
            <section class="home-logo d-flex justify-content-center align-items-center">
                <picture>
                    <img src="<?php echo URL_IMAGES; ?>logo.png" alt="Logo comercio">
                </picture>
            </section>
            <section class="responsv home-totales d-flex  w-100">
                <article>
                    <picture>
                        <i class="bi bi-people-fill"></i>
                    </picture>
                    <div>
                        <p>Usuarios Totales:</p>
                    </div>
                    <div>
                        <p class="cantidad" data-title="Usuarios Totales"><?php echo $cantidadUsuarios; ?></p>
                    </div>
                </article>
                <article>
                    <picture>
                        <i class="bi bi-mortarboard-fill"></i>
                    </picture>
                    <div>
                        <p>Docentes Totales:</p>
                    </div>
                    <div>
                        <p class="cantidad" data-title="Docentes Totales"><?php echo $cantidadDocentes; ?></p>
                    </div>
                </article>
                <article>
                    <picture>
                        <i class="bi bi-person-fill-gear"></i>
                    </picture>
                    <div>
                        <p>Admins Totales:</p>
                    </div>
                    <div>
                        <p class="cantidad" data-title="Admins Totales"><?php echo $cantidadAdmins; ?></p>
                    </div>
                </article>
            </section>
            <section class="home-usuario">
                <article>
                    <div>
                        <h2 class="responsive-text">Bienvenido</h2>
                        <p class="text-start responsive-text"><?php echo "$nombres $apellidoPaterno $apellidoMaterno"; ?></p>
                    </div>
                </article>
            </section>
            <section class="home-frase-img">
                <picture>
                    <img src="<?php echo URL_IMAGES; ?>comercio-persona.png" alt="Avatar">
                </picture>
            </section>
            <section class="home-frase-texto">
                <article>
                    <?php
                    try {
                        // Realizar la solicitud GET a la API
                        $response = @file_get_contents($apiUrl);

                        // Verificar si se obtuvo respuesta
                        if ($response === FALSE) {
                            throw new Exception("Error al obtener datos de la API.");
                        }

                        // Decodificar la respuesta JSON
                        $phraseData = json_decode($response, true);

                        // Verificar si la decodificación fue exitosa
                        if (json_last_error() !== JSON_ERROR_NONE) {
                            throw new Exception("Error al decodificar JSON: " . json_last_error_msg());
                        }

                        // Mostrar la frase obtenida
                        //echo "<h1>Frase del día</h1>";
                        echo "<p>“" . htmlspecialchars($phraseData["phrase"]) . "”</p>";
                        echo "<br>";
                        echo "<p>Autor: " . htmlspecialchars($phraseData["author"]) . "</p>";
                    } catch (Exception $e) {
                        // Manejar errores
                        echo "<p>“En la unión de esfuerzos está la fuerza para alcanzar grandes metas”</p>";
                        // echo "<p>Ocurrió un error al obtener el mensaje del día: " . $e->getMessage() . "</p>";
                    }
                    ?>
                </article>
            </section>
            <section class="home-datos">
                <article>
                    <div>
                        <p>DNI:</p>
                        <p><?php echo $dataUser['dni']; ?></p>
                    </div>
                    <div>
                        <p>Email:</p>
                        <p><?php echo $dataUser['email']; ?></p>
                    </div>
                    <div>
                        <p>Teléfono:</p>
                        <p><?php echo $dataUser['telefono']; ?></p>
                    </div>
                    <div>
                        <p>Dirección:</p>
                        <p><?php echo $dataUser['direccion']; ?></p>
                    </div>
                    <div>
                        <p>Usuario:</p>
                        <p><?php echo $dataUser['usuario']; ?></p>
                    </div>
                </article>
            </section>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="<?php echo URL_JS; ?>/sidebar.js"></script>
</body>

</html>