<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Recuperar contraseña</title>

  <!-- Libs -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap">

  <style>
    :root {
      --fs-base: clamp(.95rem, 2.4vw, 1rem);
      --fs-h1: clamp(1.6rem, 5vw, 2.25rem);
      --gap: clamp(1.6rem, 4vw, 2.55rem);
      --radius: 1.6rem;
      --accent: #5e8aff;
      --accent-2: #c05bff;
    }
    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0
    }

    html,
    body {
      height: 100%
    }


    body {
      font-family: Poppins, sans-serif;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      gap: 1rem;
      min-height: 100dvh;
      padding: env(safe-area-inset-top) env(safe-area-inset-right) env(safe-area-inset-bottom) env(safe-area-inset-left);
      background: url('assets/images/image8.jpg') center/cover no-repeat;
      color: #fff;
      overflow: hidden;
    }

    body::before {
      content: "";
      position: fixed;
      inset: 0;
      pointer-events: none;
      backdrop-filter: blur(4px) brightness(.65);
      -webkit-backdrop-filter: blur(4px) brightness(.65);
    }

    .card {
      width: 100%;
      max-width: 420px;
      min-height: calc(var(--gap)*7);
      position: relative;
      overflow: hidden;
      padding: calc(var(--gap)*1.4) var(--gap) calc(var(--gap)*1.2);
      border-radius: var(--radius);
      background: rgba(255, 255, 255, .10);
      border: 1px solid rgba(255, 255, 255, .25);
      box-shadow: 0 10px 32px rgba(0, 0, 0, .25);
      backdrop-filter: blur(14px) saturate(120%);
      -webkit-backdrop-filter: blur(14px) saturate(120%);
      animation: appear .6s cubic-bezier(.18, .77, .42, 1.12);
    }

    .card::before,
    .card::after {
      content: "";
      position: absolute;
      filter: blur(40px);
      opacity: .45;
      border-radius: 50%;
      width: 240px;
      height: 240px;
      mix-blend-mode: screen;
      pointer-events: none;
      background: linear-gradient(130deg, var(--accent), var(--accent-2));
      animation: blob 14s ease-in-out infinite alternate;
    }

    .card::before {
      top: -20%;
      left: -30%;
    }

    .card::after {
      bottom: -25%;
      right: -35%;
      animation-delay: 4s;
    }

    @keyframes blob {
      to {
        transform: translate(60px, 40px) scale(1.15);
      }
    }

    @keyframes appear {
      0% {
        opacity: 0;
        transform: translateY(60px) scale(.97);
      }

      100% {
        opacity: 1;
        transform: none;
      }
    }

    h1 {
      font-size: var(--fs-h1);
      font-weight: 600;
      line-height: 1.2;
      text-align: center;
      margin-bottom: calc(var(--gap)*.7);
    }

    h1 i {
      color: var(--accent);
      animation: shine 3s infinite ease-in-out;
    }

    @keyframes shine {
      50% {
        filter: brightness(1.5);
      }
    }

    .help {
      font-size: var(--fs-base);
      opacity: .85;
      text-align: center;
      margin-bottom: calc(var(--gap)*.9);
    }

    .field {
      position: relative;
      margin-bottom: calc(var(--gap)*.9);
    }

    input {
      width: 100%;
      padding: 1rem 1rem .65rem;
      padding-left: calc(1rem + 1.45em);
      font-size: var(--fs-base);
      border: none;
      border-radius: 12px;
      background: rgba(255, 255, 255, .35);
      color: #000;
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      transition: box-shadow .2s;
    }

    input:focus {
      outline: none;
      box-shadow: 0 0 0 3px rgba(94, 138, 255, .45);
    }

    label.floating {
      position: absolute;
      top: 1rem;
      left: calc(1rem + 1.45em);
      font-size: var(--fs-base);
      color: #444;
      pointer-events: none;
      transition: .18s;
    }

    input:focus+label.floating,
    input:not(:placeholder-shown)+label.floating {
      top: .25rem;
      left: calc(1rem + 1.35em);
      font-size: .75rem;
      color: var(--accent);
      font-weight: 500;
    }

    small.error {
      display: none;
      font-size: .8rem;
      color: #ffd1d1;
      margin-top: .3rem;
    }

    button {
      width: 100%;
      padding: 1rem 0;
      margin-top: calc(var(--gap)*.7);
      border: none;
      border-radius: 12px;
      font-size: clamp(.9rem, 4vw, 1.05rem);
      font-weight: 600;
      letter-spacing: .4px;
      cursor: pointer;
      background: linear-gradient(135deg, var(--accent), var(--accent-2));
      color: #fff;
      position: relative;
      overflow: hidden;
      transition: opacity .15s, transform .15s, box-shadow .15s;
    }

    button[disabled] {
      cursor: not-allowed;
      opacity: .45;
    }

    @media(hover:hover) {
      button:hover:not([disabled]) {
        transform: translateY(-3px);
        box-shadow: 0 12px 20px rgba(0, 0, 0, .32);
      }

      button::after {
        content: "";
        position: absolute;
        inset: 0 0 0 -100%;
        background: linear-gradient(120deg, transparent 45%, rgba(255, 255, 255, .4) 50%, transparent 55%);
        transform: skewX(-25deg);
        transition: transform .6s;
      }

      button:hover::after {
        transform: translateX(200%) skewX(-25deg);
      }
    }

    button:active:not([disabled]) {
      opacity: .8;
    }
    /*TOAST */
    .success {
      display: none;
      text-align: center;
      margin-top: calc(var(--gap)*.6);
      font-size: var(--fs-base);
      color: #c6ffc1;
    }

    .success i {
      animation: pop .35s ease;
    }

    @keyframes pop {
      0% {
        transform: scale(0);
      }

      80% {
        transform: scale(1.25);
      }

      100% {
        transform: scale(1);
      }
    }

    @media(min-width:576px) {
      :root {
        --radius: 1.9rem;
      }
    }

    @media(min-width:992px) {
      :root {
        --fs-base: 1rem;
        --gap: 2.55rem;
      }
    }

    @media(prefers-reduced-motion:reduce) {
      * {
        animation: none !important;
        transition: none !important
      }
    }

   
    .back-link {
      margin-top: 1.15rem;
      text-align: center;
    }

    .back-link a {
      display: inline-flex;
      align-items: center;
      gap: .4em;
      font-size: clamp(.95rem, 4vw, 1.05rem);
      font-weight: 600;
      letter-spacing: .3px;
      color: #fff;
      text-decoration: none;

      padding: .5rem .9rem;
      border: 1px solid rgba(255, 255, 255, .45);
      border-radius: 12px;
      background: rgba(255, 255, 255, .12);
      backdrop-filter: blur(8px) saturate(120%);
      -webkit-backdrop-filter: blur(8px) saturate(120%);
      transition: background .25s, transform .15s, box-shadow .15s;
    }

    @media(hover:hover) {
      .back-link a:hover {
        background: rgba(255, 255, 255, .20);
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(0, 0, 0, .28);
      }
    }

    .back-link a:active {
      transform: scale(.97);
    }
  </style>
</head>

<body>

  <form class="card" id="fpForm" action="procesar_recuperacion.php" method="POST" novalidate>
    <h1><i class="fas fa-unlock-alt me-2"></i>¿Olvidaste tu contraseña?</h1>
    <p class="help">Te enviaremos un enlace para restablecerla.</p>

    <div class="field">
      <i class="fas fa-envelope position-absolute"
        style="top:50%;left:1rem;transform:translateY(-50%);color:#666;"></i>

      <input id="email" name="email" type="email" placeholder=" "
        autocomplete="email" required
        pattern="^[a-zA-Z0-9._%+-]+@gmail\.com$"
        aria-describedby="errMsg">

      <label for="email" class="floating">Correo @gmail.com</label>

      <small class="error" id="errMsg" role="alert" aria-live="assertive">
        Introduce un correo válido de Gmail
      </small>
    </div>

    <button type="submit" id="submitBtn" disabled>Enviar enlace</button>



    <p class="success" id="okMsg" aria-live="polite">
      <i class="fas fa-check-circle me-1"></i> ¡Revisa tu bandeja de entrada!
    </p>
  </form>

  <div class="back-link">
    <a href="login.php">
      <i class="fas fa-arrow-left me-1"></i> Volver al login
    </a>
  </div>



  <script>
    const email = document.getElementById('email');
    const btn = document.getElementById('submitBtn');
    const err = document.getElementById('errMsg');
    const okMsg = document.getElementById('okMsg');
    const form = document.getElementById('fpForm');
    const pattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;

    function validate() {
      const valid = pattern.test(email.value.trim());
      btn.disabled = !valid;
      email.setAttribute('aria-invalid', !valid);
      err.style.display = valid || email.value === '' ? 'none' : 'block';
    }

    email.addEventListener('input', validate);
    email.addEventListener('blur', validate);

    form.addEventListener('submit', e => {
      const valid = pattern.test(email.value.trim());
      if (!valid) {
        e.preventDefault();
        err.style.display = 'block';
        return;
      }
    });
  </script>
</body>

</html>