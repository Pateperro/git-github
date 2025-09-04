<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Formulario de Contacto</title>
  <style>
    :root {
      --bg: #0f172a;
      --card: #111827;
      --text: #e5e7eb;
      --muted: #9ca3af;
      --accent: #6366f1;
      --accent-strong: #4f46e5;
      --ring: #a5b4fc;
      --error: #ef4444;
      --radius: 16px;
      --space: 14px;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100svh;
      display: grid;
      place-items: center;
      background: radial-gradient(80% 120% at 70% 20%, #0b1022, var(--bg));
      color: var(--text);
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol";
      padding: 24px;
    }

    .card {
      width: 100%;
      max-width: 520px;
      background: linear-gradient(180deg, rgba(255,255,255,0.04), rgba(255,255,255,0.02));
      backdrop-filter: blur(6px);
      border: 1px solid rgba(255,255,255,0.08);
      border-radius: var(--radius);
      box-shadow: 0 10px 30px rgba(0,0,0,0.35);
      padding: clamp(18px, 4vw, 28px);
    }

    h1 {
      margin: 0 0 6px;
      font-size: clamp(1.4rem, 2.5vw, 1.9rem);
      letter-spacing: 0.3px;
    }

    .subtitle {
      margin: 0 0 22px;
      color: var(--muted);
      font-size: 0.95rem;
    }

    form { display: grid; gap: 14px; }

    .field { display: grid; gap: 8px; }

    label {
      font-size: 0.92rem;
      color: var(--text);
    }

    .control {
      appearance: none;
      width: 100%;
      background: #0b1223;
      color: var(--text);
      border: 1px solid rgba(255,255,255,0.12);
      border-radius: 12px;
      padding: 12px 14px;
      font-size: 1rem;
      outline: none;
      transition: border-color .15s ease, box-shadow .15s ease, background .2s ease;
    }

    .control::placeholder { color: #8b93a7; }

    .control:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 4px color-mix(in oklab, var(--ring) 35%, transparent);
      background: #0c152a;
    }

    textarea.control {
      resize: vertical;
      min-height: 120px;
      line-height: 1.4;
    }

    .actions { margin-top: 6px; }

    button[type="submit"] {
      width: 100%;
      border: none;
      border-radius: 12px;
      padding: 12px 16px;
      font-size: 1rem;
      font-weight: 600;
      cursor: pointer;
      color: white;
      background: linear-gradient(180deg, var(--accent), var(--accent-strong));
      box-shadow: 0 8px 18px rgba(79,70,229,0.35);
      transition: transform .05s ease, filter .15s ease, box-shadow .15s ease;
    }

    button[type="submit"]:hover { filter: brightness(1.05); }
    button[type="submit"]:active { transform: translateY(1px); }

    /* Accesibilidad: estado inválido nativo */
    .control:required:user-invalid {
      border-color: var(--error);
      box-shadow: 0 0 0 4px color-mix(in oklab, var(--error) 25%, transparent);
    }

    /* Reduce motion preference */
    @media (prefers-reduced-motion: reduce) {
      * { transition: none !important; }
    }
  </style>
</head>
<body>
  <main class="card" role="region" aria-labelledby="titulo-form">
    <h1 id="titulo-form">Contacto</h1>
    <p class="subtitle">Déjanos tu nombre, correo y tu mensaje. Te responderemos pronto.</p>

    <form action="{{route('contacto.store')}}" method="GET" novalidate>
      <div class="field">
        <label for="nombre">Nombre</label>
        <input
          class="control"
          type="text"
          id="nombre"
          name="nombre"
          placeholder="Tu nombre"
          autocomplete="name"
          required
        />
      </div>

      <div class="field">
        <label for="correo">Correo</label>
        <input
          class="control"
          type="email"
          id="correo"
          name="correo"
          placeholder="tucorreo@unab.edu.co"
          autocomplete="email"
          inputmode="email"
          required
        />
      </div>

      <div class="field">
        <label for="mensaje">Mensaje</label>
        <textarea
          class="control"
          id="mensaje"
          name="mensaje"
          placeholder="Escribe tu mensaje aquí..."
          required
        ></textarea>
      </div>

      <div class="actions">
        <button type="submit">Enviar</button>
      </div>
    </form>
  </main>
</body>
</html>
