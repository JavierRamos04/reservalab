<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>ReservaLab - Sistema de Reservas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="ReservaLab: sistema avanzado para reservas de laboratorios y aulas. Experimenta innovación, seguridad y excelencia en la administración de espacios.">
  <meta name="robots" content="index, follow">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
    :root {
      --primary-color: #5563DE;
      --secondary-color: #3b4ecb;
      --accent-color: #F2AA4C;
      --bg-light: #f5f5f5;
      --bg-dark: #111;
      --text-light: #fff;
      --text-dark: #222;
      --overlay-color: rgba(0, 0, 0, 0.65);
      --transition-speed: 0.3s;
    }
    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    html,
    body {
      margin: 0;
      padding: 0;
      font-family: 'Roboto', sans-serif;
      background: var(--bg-light);
      color: var(--text-dark);
      scroll-behavior: smooth;
    }
    .navbar {
      transition: background-color var(--transition-speed);
      background: transparent;
    }

    .navbar.scrolled {
      background-color: rgba(33, 37, 41, 0.9);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .navbar-brand {
      font-family: 'Montserrat', sans-serif;
      font-size: 1.8rem;
      font-weight: 700;
      letter-spacing: 1px;
    }

    .navbar-nav .nav-link {
      font-size: 1rem;
      margin-left: 1rem;
      transition: color var(--transition-speed);
    }

    .navbar-nav .nav-link:hover {
      color: var(--accent-color);
    }
    .hero {
      position: relative;
      height: 100vh;
      background: url('assets/images/image2.jpg') center center/cover no-repeat;
      background-attachment: fixed;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: var(--text-light);
    }

    /*                                                            R E S P O N S I V E                                    */
    @media (max-width: 768px) {
      .hero {
        background-attachment: scroll;
      }
    }

    .hero::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      /*background: linear-gradient(135deg, rgba(85, 99, 222, 0.7), rgba(59, 78, 203, 0.7));*/
      mix-blend-mode: overlay;
      opacity: 0.85;
      z-index: 1;
      animation: pulse 8s infinite alternate;
    }

    @keyframes pulse {
      from {
        opacity: 0.8;
      }

      to {
        opacity: 0.9;
      }
    }

    .hero-content {
      position: relative;
      z-index: 2;
      padding: 2rem;
      border-radius: 15px;
      background: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(8px);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    .hero-content h1 {
      font-family: 'Montserrat', sans-serif;
      font-size: 3.5rem;
      font-weight: 700;
      margin-bottom: 1rem;
      text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.8);
    }

    .hero-content p {
      font-size: 1.2rem;
      margin-bottom: 2rem;
    }

    .btn-hero {
      padding: 0.75rem 1.75rem;
      border-radius: 50px;
      font-size: 1.1rem;
      font-weight: 600;
      text-transform: uppercase;
      transition: transform var(--transition-speed), box-shadow var(--transition-speed);
      margin: 0 0.5rem;
    }

    .btn-hero:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }

    .btn-primary-hero {
      background-color: var(--primary-color);
      border: none;
      color: var(--text-light);
    }

    .btn-outline-hero {
      background: transparent;
      border: 2px solid var(--text-light);
      color: var(--text-light);
    }
    .scroll-down {
      position: absolute;
      bottom: 20px;
      left: 50%;
      transform: translateX(-50%);
      font-size: 2rem;
      color: var(--text-light);
      animation: bounce 2s infinite;
      z-index: 2;
    }

    @keyframes bounce {

      0%,
      20%,
      50%,
      80%,
      100% {
        transform: translateX(-50%) translateY(0);
      }

      40% {
        transform: translateX(-50%) translateY(-10px);
      }

      60% {
        transform: translateX(-50%) translateY(-5px);
      }
    }
    .svg-divider {
      position: relative;
    }

    .svg-divider svg {
      display: block;
      width: 100%;
      height: 100px;
    }
    .features {
      padding: 4rem 1rem;
      background: var(--bg-light);
      color: var(--text-dark);
    }

    .features h2 {
      font-family: 'Montserrat', sans-serif;
      font-size: 2.75rem;
      text-align: center;
      margin-bottom: 2rem;
      font-weight: 700;
    }

    .feature-card {
      background: #fff;
      border-radius: 15px;
      padding: 2rem;
      margin-bottom: 2rem;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      transition: transform var(--transition-speed);
    }

    .feature-card:hover {
      transform: translateY(-10px);
    }

    .feature-icon {
      font-size: 3rem;
      color: var(--primary-color);
      margin-bottom: 1rem;
    }

    .feature-card h5 {
      font-family: 'Montserrat', sans-serif;
      font-size: 1.5rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .feature-card p {
      font-size: 1rem;
      line-height: 1.5;
    }
    .impact {
      padding: 4rem 1rem;
      background: var(--bg-light);
      color: var(--text-dark);
    }

    .impact h2 {
      font-family: 'Montserrat', sans-serif;
      font-size: 2.75rem;
      text-align: center;
      margin-bottom: 2rem;
      font-weight: 700;
    }

    .impact .counter-card {
      text-align: center;
      padding: 2rem;
      border-radius: 15px;
      background: rgba(255, 255, 255, 0.05);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      transition: transform var(--transition-speed);
      margin-bottom: 2rem;
    }

    .impact .counter-card:hover {
      transform: translateY(-10px);
    }

    .impact .counter-card i {
      font-size: 3rem;
      /*color: var(--accent-color);*/
      color: var(--primary-color);
      margin-bottom: 1rem;
    }

    .impact .counter-card h2 {
      font-size: 3rem;
      margin-bottom: 0.5rem;
    }

    .impact .counter-card p {
      font-size: 1.1rem;
    }
    .flip-section {
      padding: 4rem 1rem;
      background: var(--bg-dark);
      color: var(--text-light);
    }

    .flip-section h2 {
      font-family: 'Montserrat', sans-serif;
      font-size: 2.75rem;
      text-align: center;
      margin-bottom: 2rem;
      font-weight: 700;
    }

    .flip-card-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 2rem;
    }

    .flip-card {
      background-color: transparent;
      width: 300px;
      height: 300px;
      perspective: 1000px;
    }

    .flip-card-inner {
      position: relative;
      width: 100%;
      height: 100%;
      transition: transform var(--transition-speed);
      transform-style: preserve-3d;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      border-radius: 15px;
    }

    .flip-card:hover .flip-card-inner {
      transform: rotateY(180deg);
    }

    .flip-card-front,
    .flip-card-back {
      position: absolute;
      width: 100%;
      height: 100%;
      backface-visibility: hidden;
      border-radius: 15px;
    }

    .flip-card-front {
      background: var(--primary-color);
      color: var(--text-light);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }

    .flip-card-front i {
      font-size: 3rem;
      margin-bottom: 1rem;
    }

    .flip-card-front h3 {
      font-family: 'Montserrat', sans-serif;
      font-size: 1.5rem;
      margin-bottom: 0.5rem;
    }

    .flip-card-front p {
      font-size: 0.9rem;
    }

    .flip-card-back {
      background: var(--secondary-color);
      color: var(--text-light);
      transform: rotateY(180deg);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      text-align: center;
    }

    .flip-card-back p {
      font-size: 0.95rem;
      line-height: 1.5;
    }

    /*                                                            R E S P O N S I V E                                    */
    @media (max-width: 768px) {
      .flip-card {
        width: 250px;
        height: 250px;
      }
    }
    footer {
      background: #212529;
      color: #ccc;
      padding: 20px 0;
      text-align: center;
    }

    footer a {
      color: #ccc;
      transition: color var(--transition-speed);
    }

    footer a:hover {
      text-decoration: underline;
      color: var(--accent-color);
    }

    /*                                                            R E S P O N S I V E                                    */
    @media (max-width: 992px) {
      .hero-content h1 {
        font-size: 2.8rem;
      }

      .hero-content p {
        font-size: 1rem;
      }
    }

    @media (max-width: 768px) {
      .hero-content h1 {
        font-size: 2.5rem;
      }

      .hero-content p {
        font-size: 0.95rem;
      }
    }

    @media (max-width: 576px) {
      .hero-content {
        padding: 1.5rem;
      }

      .btn-hero {
        font-size: 1rem;
        padding: 0.65rem 1.5rem;
      }
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#">ReservaLab</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="login.php">Iniciar Sesión</a></li>
          <li class="nav-item"><a class="nav-link" href="registrar.php">Registrarse</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <section class="hero">
    <div class="hero-content animate__animated animate__fadeIn">
      <h1>Gestiona tus Reservas de Laboratorios y Aulas</h1>
      <p>La manera más innovadora y segura de reservar espacios.</p>
      <a href="login.php" class="btn btn-primary btn-hero btn-primary-hero">Iniciar Sesión</a>
      <a href="registrar.php" class="btn btn-outline-light btn-hero btn-outline-hero">Registrarse</a>
    </div>
    <div class="scroll-down">
      <i class="fas fa-chevron-down"></i>
    </div>
  </section>
  <div class="svg-divider">
    <svg viewBox="0 0 1200 120" preserveAspectRatio="none">
      <path d="M0,0 C600,100 600,100 1200,0 L1200,120 L0,120 Z" style="fill: var(--bg-light);"></path>
    </svg>
  </div>
  <section class="features">
    <div class="container">
      <h2 data-aos="fade-up">Ventajas de ReservaLab</h2>
      <div class="row">
        <div class="col-md-4" data-aos="fade-up">
          <div class="feature-card">
            <i class="fas fa-user-shield feature-icon"></i>
            <h5>Seguridad</h5>
            <p>Acceso restringido a profesores y administradores para mayor control.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
          <div class="feature-card">
            <i class="fas fa-calendar-check feature-icon"></i>
            <h5>Reservas Eficientes</h5>
            <p>Calendario interactivo previene reservas en horarios inapropiados y mejora la administración.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
          <div class="feature-card">
            <i class="fas fa-bolt feature-icon"></i>
            <h5>Rápido y Fácil</h5>
            <p>Interfaz moderna y responsiva para una experiencia ágil, sin complicaciones.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="flip-section">
    <div class="container">
      <h2 data-aos="fade-up" data-aos-delay="100">Descubre ReservaLab</h2>
      <div class="flip-card-container">
        <div class="flip-card" data-aos="flip-right" data-aos-delay="200">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <i class="fas fa-laptop-code"></i>
              <h3>Interfaz Intuitiva</h3>
              <p>Explora una experiencia digital de alta calidad.</p>
            </div>
            <div class="flip-card-back">
              <p>Una interfaz diseñada para maximizar la eficiencia y brindar una experiencia de usuario fluida, optimizada para cualquier dispositivo.</p>
            </div>
          </div>
        </div>
        <div class="flip-card" data-aos="flip-right" data-aos-delay="300">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <i class="fas fa-shield-alt"></i>
              <h3>Seguridad Avanzada</h3>
              <p>Tus datos siempre protegidos.</p>
            </div>
            <div class="flip-card-back">
              <p>Protocolos de seguridad de última generación garantizan la protección total de tu información.</p>
            </div>
          </div>
        </div>
        <div class="flip-card" data-aos="flip-right" data-aos-delay="400">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <i class="fas fa-sync-alt"></i>
              <h3>Actualización Continua</h3>
              <p>Innovación constante.</p>
            </div>
            <div class="flip-card-back">
              <p>Nos actualizamos continuamente para ofrecerte soluciones en tiempo real, anticipándonos a tus necesidades.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Sección Impacto (Nuevos Elementos Visuales) 
  <section class="impact">
    <div class="container">
      <h2 data-aos="fade-up">Nuestro Impacto</h2>
      <div class="row text-center">
        <div class="col-md-4" data-aos="fade-up">
          <div class="counter-card">
            <i class="fas fa-check-circle"></i>
            <h2 class="counter" data-target="10000">0</h2>
            <p>Reservas Completadas</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
          <div class="counter-card">
            <i class="fas fa-user-friends"></i>
            <h2 class="counter" data-target="5000">0</h2>
            <p>Usuarios Confiados</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
          <div class="counter-card">
            <i class="fas fa-university"></i>
            <h2 class="counter" data-target="250">0</h2>
            <p>Instituciones Asociadas</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  -->

  <footer>
    <div class="container">
      <p>&copy; 2025 ReservaLab. Todos los derechos reservados. | Desarrollado por JaviDevLab</p>
    </div>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000,
      once: true
    });
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', () => {
      if (window.scrollY > 50) navbar.classList.add('scrolled');
      else navbar.classList.remove('scrolled');
    });


    function animateCounters(entries, observer) {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const counter = entry.target;
          const target = +counter.getAttribute('data-target');
          const speed = 200;
          const updateCount = () => {
            const current = +counter.innerText;
            const increment = target / speed;
            if (current < target) {
              counter.innerText = Math.ceil(current + increment);
              setTimeout(updateCount, 20);
            } else {
              counter.innerText = target;
            }
          };
          updateCount();
          observer.unobserve(counter);
        }
      });
    }
    const observer = new IntersectionObserver(animateCounters, {
      threshold: 0.6
    });
    document.querySelectorAll('.counter').forEach(counter => {
      observer.observe(counter);
    });
  </script>
</body>

</html>