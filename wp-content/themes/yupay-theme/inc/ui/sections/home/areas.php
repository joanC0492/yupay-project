<?php
$home_areas_texto_superior = get_field('home_areas_texto_superior');
$home_areas_titulo = get_field('home_areas_titulo');
$home_areas_descripcion = get_field('home_areas_descripcion'); // textarea
?>
<!-- Áreas Temáticas -->
<section class="section areas" id="areas">
  <div class="container">
    <div class="section-header">
      <?php if (!empty($home_areas_texto_superior)): ?>
        <span class="section-label"><?= esc_html($home_areas_texto_superior) ?></span>
      <?php endif; ?>
      <?php if (!empty($home_areas_titulo)): ?>
        <h2 class="section-title"><?= esc_html($home_areas_titulo) ?></h2>
      <?php endif; ?>
      <?php if (!empty($home_areas_descripcion)): ?>
        <p class="section-subtitle">
          <?= esc_html($home_areas_descripcion) ?>
        </p>
      <?php endif; ?>
    </div>
    <div class="areas-grid">
      <?php
      // Obtener todos los términos de la taxonomía 'areas'
      $areas_terms = get_terms([
        'taxonomy' => 'areas',
        'hide_empty' => false,
        'orderby' => 'term_id',
        'order' => 'ASC',
      ]);

      if (!empty($areas_terms) && !is_wp_error($areas_terms)):
        foreach ($areas_terms as $term):
          // Obtener campos ACF del término
          $areas_icono = get_field('areas_icono', $term);
          $areas_card_texto_inferior = get_field('areas_card_texto_inferior', $term);
          $areas_card_imagen_principal = get_field('areas_card_imagen_principal', $term);
          $term_link = get_term_link($term);
          ?>
          <a href="<?= esc_url($term_link) ?>" class="area-card">
            <?php if (!empty($areas_card_imagen_principal)): ?>
              <img
                src="<?= esc_url(is_array($areas_card_imagen_principal) ? $areas_card_imagen_principal['url'] : $areas_card_imagen_principal) ?>"
                alt="<?= esc_attr($term->name) ?>">
            <?php endif; ?>

            <div class="area-overlay">
              <?php if (!empty($areas_icono)): ?>
                <div class="area-icon">
                  <img src="<?= esc_url(is_array($areas_icono) ? $areas_icono['url'] : $areas_icono) ?>"
                    alt="<?= esc_attr($term->name) ?>" class="svg">
                </div>
              <?php endif; ?>

              <h3 class="area-name"><?= esc_html($term->name) ?></h3>

              <span class="area-arrow">
                <?= !empty($areas_card_texto_inferior) ? esc_html($areas_card_texto_inferior) : 'Ver programas' ?>
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
              </span>
            </div>
          </a>
          <?php
        endforeach;
      endif;
      ?>
    </div>
  </div>
</section>
