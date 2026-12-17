<?php

require('includes/config.inc.php');
require('includes/get-variable-handling.php');
$current = 'obra_curso';
$obra = 'puan_888';

echo "
	<script>
		var section_detalle = true
		var obra = 'puan_888'
	</script>
	";

?>

<!DOCTYPE html>
<html lang="es">

<head>
  <!-- Tag Manager Head -->
  <?php include_once("./includes/tag_manager_head.php"); ?>

  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Edificio de viviendas a metros del Parque Chacabuco. Unidades de 1 y 2 ambientes de 16 unidades con local comercial en PB.">
  <title>VQZ - Desarrollos - Puan 888 - CABA</title>

  <!-- Favicons -->
  <?php include('includes/favicon.php'); ?>

  <link rel="stylesheet" type="text/css" href="./node_modules/normalize.css/normalize.css">
  <link rel="stylesheet" type="text/css" href="./fontawesome/css/all.min.css">
  <link rel="stylesheet" type="text/css" href="./node_modules/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" type="text/css" href="./node_modules/aos/dist/aos.css" />
  <link rel="stylesheet" type="text/css" href="./node_modules/lightbox2/dist/css/lightbox.min.css" />
  <link rel="stylesheet" type="text/css" href="./css/app.css">
	<link rel="stylesheet" type="text/css" href="./css/cookieconsent.css">
</head>

<body>
  <!-- Tag Manager Body -->
  <?php include_once("./includes/tag_manager_body.php"); ?>

  <!-- Contenido OBRA DETALLE -->
  <section id="app" class="obra_detalle aranguren_1061 muniz_1060 puan_888">

    <!-- Manchas -->
    <div id="manchas_top"></div>
    <div id="manchas_middle"></div>
    <div id="manchas_bottom"></div>
    <!-- Manchas end -->

    <!-- Header -->
    <?php include_once('./includes/header.php'); ?>

    <!-- Video -->
    <section class="first_section video_content">
      <div class="video">
        <video playsinline="playsinline" autoplay="autoplay" muted="muted" loop="loop">
          <source src="videos/puan.mp4" type="video/mp4">
        </video>
      </div>
      <div data-aos="fade-left" class="direccion">
        <h1>
          <span class="calle bebas">puan</span>
          <span class="numero bebas">888</span>
        </h1>
      </div>
    </section>
    <!-- Video end -->

    <!-- Caracteristicas -->
    <section class="container caracteristicas">

      <div class="row">
        <div class="col-md-6">
          <h2 data-aos="fade-up" class="bebas">ALGO<br><span>NUEVO ESTÁ<br>LLEGANDO</span></h2>
        </div>
        <div class="col-md-6">
          <p data-aos="fade-up">
            Edificio de viviendas a metros del Parque Chacabuco. Unidades de 1 y 2 ambientes de 16 unidades con local comercial en PB
          </p>
          <p data-aos="fade-up">
            Además, el proyecto combina diseño moderno y practicidad, con espacios bien aprovechados y detalles pensados para el día a día.
          </p>
          <p data-aos="fade-up">
            La planta baja suma un local comercial que aporta movimiento y comodidad al entorno, mientras que las 16 unidades ofrecen una propuesta ideal tanto para vivir como para invertir en una zona con excelente conectividad y servicios.
          </p>
          <a data-aos="fade-up" class="btn_brochure bebas" href="./pdf/brochure-puan-888-web.pdf" download="brochure-puan-888.pdf" target="_blank" rel="noopener">
            <i class="fa-solid fa-file-arrow-down"></i> descargar brochure
          </a>
        </div>
      </div>

      <div class="row">
        <div class="col-md-8 offset-md-2 col-lg-6 offset-lg-3">
          <h2 class="bebas ultimas_unidades">inicio de obra marzo 2026</h2>
        </div>
      </div>

    </section>
    <!-- Caracteristicas end -->

    <!-- Planos -->
    <section class="container planos_proximamente">
      <div class="row">
        <div class="col-md-12">
          <h2 data-aos="fade-up" class="bebas">planos disponibles PROXIMAMENTE</h2>
        </div>
      </div>
    </section>
    <!-- Planos end -->

    <!-- Avance de Obra -->
    <section class="container avance">
      <div class="row">

        <div class="col-md-12 content_title">
          <h2 data-aos="fade-up" class="bebas">AVANCE DE OBRA</h2>
        </div>

        <div class="col-md-12 content_avances">

          <div data-aos="fade-up" class="etapa">
            <div class="content_number">
              <p id="demolicion" data-value="100" class="percentage bebas">100</p><span class="bebas">%</span>
            </div>
            <span class="circle first">
              <i class="fa-solid fa-bars-progress"></i>
            </span>
            <p class="title bebas">demolición</p>
          </div>

          <div data-aos="fade-up" class="etapa">
            <div class="content_number">
              <p id="excavacion" data-value="100" class="percentage bebas">100</p><span class="bebas">%</span>
            </div>
            <span class="circle">
              <i class="fa-solid fa-bars-progress"></i>
            </span>
            <p class="title bebas">EXCAVACIÓN</p>
          </div>

          <div data-aos="fade-up" class="etapa">
            <div class="content_number">
              <p id="extructuras" data-value="40" class="percentage bebas">40</p><span class="bebas">%</span>
            </div>
            <span class="circle">
              <i class="fa-solid fa-bars-progress"></i>
            </span>
            <p class="title bebas">ESTRUCTURAS</p>
          </div>

          <div data-aos="fade-up" class="etapa">
            <div class="content_number">
              <p id="mamposteria" data-value="0" class="percentage bebas">0</p><span class="bebas">%</span>
            </div>
            <span class="circle">
              <i class="fa-solid fa-bars-progress"></i>
            </span>
            <p class="title bebas">MAMPOSTERÍA</p>
          </div>

          <div data-aos="fade-up" class="etapa">
            <div class="content_number">
              <p id="instalaciones" data-value="0" class="percentage bebas">0</p><span class="bebas">%</span>
            </div>
            <span class="circle">
              <i class="fa-solid fa-bars-progress"></i>
            </span>
            <p class="title bebas">INSTALACIONES</p>
          </div>

          <div data-aos="fade-up" class="etapa">
            <div class="content_number">
              <p id="terminaciones" data-value="0" class="percentage bebas">0</p><span class="bebas">%</span>
            </div>
            <span class="circle last">
              <i class="fa-solid fa-bars-progress"></i>
            </span>
            <p class="title bebas">TERMINACIONES</p>
          </div>

        </div>
      </div>
    </section>
    <!-- Avance de Obra end -->

    <!-- Galería -->
    <section class="container galeria">

      <div class="row">
				<div class="col-md-6">
					<a
						data-aos="fade-up"
						href="./img/obras-individuales/puan-888/puan-frente.jpg"
						data-lightbox="puan"
						data-title="Frente Puan 888"
						data-alt="frente puan 888 large">
						<img class="img-fluid" src="./img/obras-individuales/puan-888/puan-frente.jpg" alt="frente puan 888">
						<div class="content">
							<h4 class="bebas">frente</h4>
						</div>
					</a>
				</div>

				<div class="col-md-6">
					<a
						data-aos="fade-up"
						href="./img/obras-individuales/puan-888/puan-frente-2.jpg"
						data-lightbox="puan"
						data-title="Contrafrente Puan 888"
						data-alt="contrafrente puan 888 large">
						<img class="img-fluid" src="./img/obras-individuales/puan-888/puan-frente-2.jpg" alt="frente puan 888 - 2">
						<div class="content">
							<h4 class="bebas">frente</h4>
						</div>
					</a>
				</div>
			</div>

      <div class="row">
        <div class="col-md-12">
          <a
            data-aos="fade-up"
            href="./img/obras-individuales/puan-888/puan-planta-baja.jpg"
            data-lightbox="puan"
            data-title="Planta Baja Puan 888"
            data-alt="Planta Baja Puan 888 large">
            <img class="img-fluid" src="./img/obras-individuales/puan-888/puan-planta-baja.jpg" alt="Planta Baja Puan 888">
            <div class="content">
              <h4 class="bebas">Planta Baja</h4>
            </div>
          </a>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <a
            data-aos="fade-up"
            href="./img/obras-individuales/puan-888/puan-cocina.jpg"
            data-lightbox="puan"
            data-title="Cocina Puan 888"
            data-alt="Cocina Puan 888 large">
            <img class="img-fluid" src="./img/obras-individuales/puan-888/puan-cocina.jpg" alt="Cocina Puan 888">
            <div class="content">
              <h4 class="bebas">Cocina</h4>
            </div>
          </a>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <a
            data-aos="fade-up"
            href="./img/obras-individuales/puan-888/puan-living-comedor-a.jpg"
            data-lightbox="puan"
            data-title="Living Comedor - Balcon Puan 888"
            data-alt="Living Comedor - Balcon Puan 888 large">
            <img class="img-fluid" src="./img/obras-individuales/puan-888/puan-living-comedor-a.jpg" alt="Living Comedor - Balcon Puan 888">
            <div class="content">
              <h4 class="bebas">Living Comedor - balcon</h4>
            </div>
          </a>
        </div>
      </div>

      <div class="row">
        <div class="col-md-12">
          <a
            data-aos="fade-up"
            href="./img/obras-individuales/puan-888/puan-living-comedor-b.jpg"
            data-lightbox="puan"
            data-title="Living Comedor Puan 888"
            data-alt="Living Comedor Puan 888 large">
            <img class="img-fluid" src="./img/obras-individuales/puan-888/puan-living-comedor-b.jpg" alt="Living Comedor Puan 888">
            <div class="content">
              <h4 class="bebas">Living Comedor</h4>
            </div>
          </a>
        </div>
      </div>

    </section>
    <!-- Galería end -->

    <!--  Ubicación -->
    <section class="ubicacion container-fluid">

      <div class="container">
        <div class="row">
          <div class="col-md-8 offset-md-2">
            <h2 data-aos="fade-up" class="bebas">UBICACIÓN</h2>

            <p data-aos="fade-up" class="featured">
              Parque Chacabuco, Corazón de la ciudad.
            </p>

            <p data-aos="fade-up">
              Parque Chacabuco es uno de esos barrios que enamoran por su equilibrio: verde, vida de barrio y buena conexión con el resto de la ciudad. Su gran protagonista es el Parque Chacabuco, un pulmón verde ideal para salir a caminar, hacer deporte o simplemente desconectar sin irte lejos.
            </p>

            <p data-aos="fade-up">
              Con calles tranquilas, comercios de cercanía y accesos ágiles, es una zona muy buscada tanto para vivir como para invertir: combina la calma de lo residencial con la comodidad de tener todo a mano, en un entorno que sigue valorizándose con el tiempo.
            </p>
          </div>
        </div>
      </div>

      <div data-aos="fade-up" class="content_map">

        <div class="consent-embed-placeholder" data-embed-type="maps" data-embed-src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3282.8732559061405!2d-58.44731072378529!3d-34.63264307294403!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x95bcca34668e57a7%3A0x866676b97dd2fe3a!2sParque%20Chacabuco%2C%20Pu%C3%A1n%20888%2C%20C1406CQR%20Cdad.%20Aut%C3%B3noma%20de%20Buenos%20Aires!5e0!3m2!1ses!2sar!4v1769452677122!5m2!1ses!2sar" data-embed-title="Mapa de ubicación - Puán 888">
          <p>Este contenido está alojado en Google Maps. Para verlo, aceptá las cookies de contenido embebido.</p>
          <button type="button" class="consent-embed-accept">Aceptar y ver contenido</button>
        </div>

        <div data-aos="fade-left" class="content_medios">

          <div class="medios">
            <img class="img-fluid" src="./img/obras-individuales/icono-subte.png" alt="icono subte">
            <h4>Subte:</h4>
            <p>Líneas <br>E</p>
          </div>

          <div class="medios">
            <img class="img-fluid" src="./img/obras-individuales/icono-tren.png" alt="icono tren">
            <h4>Tren:</h4>
            <p>Línea <br>Sarmiento</p>
          </div>

          <div class="medios">
            <img class="img-fluid" src="./img/obras-individuales/icono-colectivo.png" alt="icono colectivo">
            <h4>Colectivos:</h4>
            <p>Líneas <br>97-103-117<br />145-8-46-50</p>
          </div>

        </div>

      </div>

    </section>
    <!--  Ubicación end -->

    <!-- Contacto -->
    <?php include_once('./includes/modulo-contacto.php'); ?>

  </section>
  <!-- Contenido OBRA DETALLE end -->

  <!-- Footer -->
  <?php include_once('./includes/footer.php'); ?>

  <script src="https://www.google.com/recaptcha/api.js?render=<?= $_ENV['RECAPTCHA_KEY_SITE'] ?>"></script>
  <script src="./dist/bundle.js"></script>

</body>

</html>