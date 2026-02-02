<?php
$home_equipo_texto_superior = get_field('home_equipo_texto_superior');
$home_equipo_titulo = get_field('home_equipo_titulo');
$home_equipo_descripcion = get_field('home_equipo_descripcion');
$home_equipo_docente = get_field('home_equipo_docente'); // Repetidor
?>
<!-- Docentes Section (Carrusel) -->
<section class="section docentes" id="docentes">
  <div class="container">
    <div class="section-header">
      <?php if (!empty($home_equipo_texto_superior)): ?>
        <span class="section-label"><?= esc_html($home_equipo_texto_superior) ?></span>
      <?php endif; ?>

      <?php if (!empty($home_equipo_titulo)): ?>
        <h2 class="section-title"><?= esc_html($home_equipo_titulo) ?></h2>
      <?php endif; ?>

      <?php if (!empty($home_equipo_descripcion)): ?>
        <div class="section-subtitle"><?= wp_kses_post($home_equipo_descripcion) ?></div>
      <?php endif; ?>
    </div>
  </div>

  <?php if (!empty($home_equipo_docente)): ?>
    <div class="docentes-slider-container">
      <div class="docentes-slider">
        <?php foreach ($home_equipo_docente as $docente):
          $imagen_docente = $docente['imagen_docente'];
          $titulo_docente = $docente['titulo_docente'];
          $biografia_docente = $docente['biografia_docente'];
          ?>
          <div class="docente-card">
            <?php if (!empty($imagen_docente)): ?>
              <img src="<?= esc_url(is_array($imagen_docente) ? $imagen_docente['url'] : $imagen_docente) ?>"
                alt="<?= esc_attr(is_array($imagen_docente) ? ($imagen_docente['alt'] ?? $titulo_docente) : $titulo_docente) ?>"
                class="docente-image">
            <?php endif; ?>

            <div class="docente-info">
              <?php if (!empty($titulo_docente)): ?>
                <h3 class="docente-name"><?= esc_html($titulo_docente) ?></h3>
              <?php endif; ?>

              <?php if (!empty($biografia_docente)): ?>
                <p class="docente-bio"><?= esc_html($biografia_docente) ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>

        <!-- Duplicado para loop infinito -->
        <?php foreach ($home_equipo_docente as $docente):
          $imagen_docente = $docente['imagen_docente'];
          $titulo_docente = $docente['titulo_docente'];
          $biografia_docente = $docente['biografia_docente'];
          ?>
          <div class="docente-card">
            <?php if (!empty($imagen_docente)): ?>
              <img src="<?= esc_url(is_array($imagen_docente) ? $imagen_docente['url'] : $imagen_docente) ?>"
                alt="<?= esc_attr(is_array($imagen_docente) ? ($imagen_docente['alt'] ?? $titulo_docente) : $titulo_docente) ?>"
                class="docente-image">
            <?php endif; ?>

            <div class="docente-info">
              <?php if (!empty($titulo_docente)): ?>
                <h3 class="docente-name"><?= esc_html($titulo_docente) ?></h3>
              <?php endif; ?>

              <?php if (!empty($biografia_docente)): ?>
                <p class="docente-bio"><?= esc_html($biografia_docente) ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</section>
