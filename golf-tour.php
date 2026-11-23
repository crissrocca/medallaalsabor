<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="assets/css/common.css" />
  <link rel="stylesheet" href="assets/css/golf-tour.css" />
  <title>MS Golf Tour · Medalla al Sabor</title>
  <meta name="description"
    content="Un circuito invitacional que conecta golf, gastronomía, relaciones empresariales y contenido." />
  <meta property="og:type" content="website" />
  <meta property="og:locale" content="es_ES" />
  <meta property="og:title" content="MS Golf Tour | Medalla al Sabor" />
  <meta property="og:description"
    content="Un circuito privado que conecta golf, gastronomía, relaciones empresariales y contenido." />
  <link rel="icon" href="assets/images/favicon.svg" type="image/svg+xml" />
  <script src="assets/js/reveal.js" defer></script>
</head>

<body>
  <main class="golf-page">
    <div class="golf-topbar">
      <p>MS Golf Tour · Una iniciativa de Medalla al Sabor</p>
      <p>Invitacional privado</p>
    </div>
    <header class="golf-header">
      <a href="/" class="golf-parent-brand" aria-label="Volver a Medalla al Sabor"><img
          src="assets/images/medalla-al-sabor.png" alt="Medalla al Sabor" /><span>MS<br />Golf Tour</span></a>
      <nav aria-label="Navegación de MS Golf Tour">
        <a href="#concepto">El concepto</a><a href="#experiencia">La experiencia</a><a href="#marcas-golf">Para
          marcas</a>
      </nav>
      <details class="mobile-menu">
        <summary aria-label="Abrir navegación"><img src="assets/images/burger-menu.png" width="38px" height="auto">
        </summary>
        <nav aria-label="Navegación móvil">
          <a href="#concepto">El concepto</a>
          <a href="#experiencia">La experiencia</a>
          <a href="#marcas-golf">Para marcas</a>
          <a href="#contacto-golf">Solicitar una reunión</a>
        </nav>
      </details>
      <a class="golf-header-cta" href="mailto:medallaalsabor@coe.es" target="_blank">Solicitar una reunión <span
          aria-hidden="true">↗</span></a>
    </header>
    <section class="golf-hero">
      <div class="golf-hero-copy" data-reveal="fade-up">
        <p class="golf-kicker">Golf · Gastronomía · Relaciones · Contenido</p>
        <h1>Tiempo de calidad.<br /><em>Relaciones que avanzan.</em></h1>
        <p class="golf-intro">
          Un circuito invitacional privado que reúne a empresas e instituciones en torno al deporte, la excelencia
          gastronómica española y una forma más humana de generar oportunidades, con la mirada puesta en el camino
          hacia Los Ángeles 2028.
        </p>
        <div class="golf-hero-actions">
          <a class="golf-button golf-button-light" href="#concepto">Descubrir el Tour <span
              aria-hidden="true">↓</span></a><a href="/" class="golf-inline-link">Volver a Medalla al Sabor
            <span aria-hidden="true">↗</span></a>
        </div>
      </div>
      <div class="golf-hero-art" aria-hidden="true" data-reveal="scale">
        <div class="golf-orbit golf-orbit-one"></div>
        <div class="golf-orbit golf-orbit-two"></div>
        <div class="golf-orbit golf-orbit-three"></div>
        <div class="golf-monogram">
          <span>MS</span><small>GOLF<br />TOUR</small>
        </div>
        <p>El recorrido<br />es parte del encuentro.</p>
        <div class="golf-hole-marker">
          <span>18</span><small>HOYOS<br />PARA CONECTAR</small>
        </div>
      </div>
    </section>
    <section class="golf-statement" id="concepto">
      <!-- Cambiado muted=0 por muted=1 para asegurar que el autoplay no sea bloqueado en Safari -->
      <iframe title="vimeo-player"
        src="https://player.vimeo.com/video/1234805103?h=aab38ec604&autoplay=1&muted=1&loop=1&playsinline=1&background=1"
        width="640" height="360" frameborder="0" referrerpolicy="strict-origin-when-cross-origin"
        allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share"
        allowfullscreen></iframe>

      <!-- Opcional: Indicador visual para invitar al toque -->
      <button id="btn-unmute"
        style="position: absolute; bottom: 20px; right: 20px; z-index: 10; background: rgba(0,0,0,0.6); color: #fff; border: none; padding: 8px 14px; border-radius: 4px; font-size: 12px; cursor: pointer;">
        🔊 Activar sonido
      </button>
    </section>

    <script src="https://player.vimeo.com/api/player.js"></script>
    <script>
      const container = document.getElementById('concepto');
      const iframe = container.querySelector('iframe');
      const player = new Vimeo.Player(iframe);
      const unmuteBtn = document.getElementById('btn-unmute');

      // Control de reproducción según visibilidad en pantalla
      new IntersectionObserver(([e]) => e.isIntersecting ? player.play() : player.pause(), { threshold: 0.5 })
        .observe(container);

      // Función para desmutear tras la primera interacción del usuario
      function enableAudio() {
        player.setMuted(false).then(() => {
          player.setVolume(1);
          if (unmuteBtn) unmuteBtn.style.display = 'none';
        }).catch(err => console.log("Safari requirió interacción directa: ", err));

        // Eliminar listeners una vez activado
        window.removeEventListener('click', enableAudio);
        window.removeEventListener('touchstart', enableAudio);
      }

      // Escuchar cualquier interacción en la página o en el botón dedicado
      window.addEventListener('click', enableAudio, { once: true });
      window.addEventListener('touchstart', enableAudio, { once: true });
    </script>
    <!--
<p class="golf-section-label"><span>01</span> El concepto</p>
<div>
<h2 data-reveal="fade-up">No organizamos torneos.<br />Construimos relaciones que generan negocio.</h2>
<div class="golf-statement-copy" data-reveal="fade-up">
<p class="golf-lead" data-reveal="fade-right">
El golf es el contexto. El verdadero producto es una comunidad empresarial construida desde el deporte, la
gastronomía, la salud y la excelencia.
</p>
<p data-reveal="fade-up">
MS Golf Tour transforma una jornada deportiva en una experiencia de relación: conversaciones sin prisa,
producto con origen, hospitality cuidada y contenidos que mantienen vivo cada encuentro.
</p>
</div>
</div> -->


    <section class="golf-value" id="experiencia">
      <div class="golf-value-heading" data-reveal="fade-up">
        <p class="golf-section-label golf-section-label-light"><span>02</span> La experiencia</p>
        <h2>Un recorrido diseñado para que las cosas ocurran.</h2>
        <p>Una experiencia selectiva antes, durante y después de cada jornada.</p>
      </div>
      <div class="golf-value-grid">
        <article data-reveal="flip">
          <span>01</span>
          <h3>Comunidad seleccionada</h3>
          <p>
            Un entorno privado para reunir a responsables de marca, dirección, instituciones y perfiles con capacidad
            de decisión.
          </p>
          <img src="assets/images/01.jpeg">
        </article>
        <article data-reveal="flip">
          <span>02</span>
          <h3>Hospitality con propósito</h3>
          <p>
            El golf crea tiempo de calidad. La gastronomía española aporta identidad, conversación y una experiencia
            que permanece.
          </p>
          <img src="assets/images/04.jpeg">
        </article>
        <article data-reveal="flip">
          <span>03</span>
          <h3>Activación de producto</h3>
          <p>
            Sabor Green lleva el producto a momentos concretos del recorrido —hoyos 1, 9 y 18— para descubrirlo,
            degustarlo y compartirlo.
          </p>
          <img src="assets/images/03.jpeg">
        </article>
        <article data-reveal="flip">
          <span>04</span>
          <h3>Contenido que amplifica</h3>
          <p>
            Cada encuentro genera piezas audiovisuales y editoriales pensadas para extender la relación más allá del
            campo.
          </p>
          <img src="assets/images/02.jpeg">
        </article>
      </div>
      <div class="golf-journey">
        <article data-reveal="fade-up">
          <span>ANTES</span>
          <h3>Invitar</h3>
          <p>Selección de perfiles, intereses compartidos y preparación de cada encuentro.</p>
        </article>
        <article data-reveal="fade-up">
          <span>DURANTE</span>
          <h3>Conectar</h3>
          <p>Golf, hospitalidad y experiencias Sabor Green en un entorno natural y saludable.</p>
        </article>
        <article data-reveal="fade-up">
          <span>DESPUÉS</span>
          <h3>Amplificar</h3>
          <p>Contenido, seguimiento y nuevas oportunidades nacidas de una relación real.</p>
        </article>
      </div>
    </section>
    <section class="golf-circuit">
      <p class="golf-section-label"><span>03</span> El recorrido</p>
      <div class="golf-circuit-title" data-reveal="fade-up">
        <p class="golf-kicker">Propuesta de circuito nacional</p>
        <h2>Campos seleccionados.<br />Un mismo punto de encuentro.</h2>
      </div>
      <!--
      <div class="golf-circuit-status" data-reveal="scale">
        <div class="golf-status-dot"></div>
        <div>
          <p>Calendario en definición</p>
          <span>Fechas, sedes y formatos se incorporarán cuando estén validados.</span>
        </div>
      </div>
-->
    </section>
    <section class="golf-brands" id="marcas-golf">
      <div class="golf-brands-copy" data-reveal="fade-up">
        <p class="golf-section-label golf-section-label-light"><span>04</span> Para marcas</p>
        <h2>Presencia que se convierte en relación.</h2>
        <p>
          Medalla al Sabor aporta el porqué: producto español, territorio, salud, cultura y personas. MS Golf Tour
          activa el cómo: encuentro, hospitality, experiencia, contenido y continuidad.
        </p>
      </div>
      <ol class="golf-benefits">
        <li data-reveal="fade-left"><span>01</span>Networking cualificado</li>
        <li data-reveal="fade-left"><span>02</span>Hospitality para clientes e invitados</li>
        <li data-reveal="fade-left"><span>03</span>Activación y presencia de producto</li>
        <li data-reveal="fade-left"><span>04</span>Contenido audiovisual reutilizable</li>
        <li data-reveal="fade-left"><span>05</span>Reputación y pertenencia a una comunidad</li>
      </ol>
    </section>
    <section class="golf-contact" id="contacto-golf">
      <div data-reveal="fade-right">
        <p class="golf-kicker">Próximo paso</p>
        <h2>Vincula hoy tu marca a una comunidad con propósito.</h2>
      </div>
      <div data-reveal="fade-up">
        <p>Cuéntanos qué relación quieres construir y prepararemos una propuesta de encaje para tu marca.</p>
        <a class="golf-button golf-button-dark" href="mailto:medallaalsabor@coe.es" target="_blank">Solicitar una
          reunión <span aria-hidden="true">↗</span></a>
      </div>
    </section>
    <aside class="golf-legal-note" data-reveal="fade-up">
      <p>
        La integración de activos, símbolos, deportistas o canales vinculados al Comité Olímpico Español, así como
        fechas, sedes y exclusividades, queda sujeta a validación y aprobación contractual.
      </p>
    </aside>
    <footer class="golf-footer">
      <div class="golf-footer-brand" data-reveal="fade-up">
        <img src="assets/images/medalla-al-sabor.png" alt="Medalla al Sabor" /><span>MS<br />Golf Tour</span>
      </div>
      <div class="golf-footer-links" data-reveal="fade-up">
        <a href="/">Medalla al Sabor</a>
        <a href="#concepto">El concepto</a>
        <a href="#experiencia">La experiencia</a>
        <a href="#marcas-golf">Para marcas</a>
      </div>
      <p>Una iniciativa de Medalla al Sabor</p>
    </footer>
  </main>
</body>

</html>