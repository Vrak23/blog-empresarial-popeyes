<?php
/**
 * Plantilla de Páginas Internas (ej. Contacto con WPForms o Formulario Integrado)
 */
get_header();

$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['popeyes_cf_submit'])) {
    $nombre  = isset($_POST['cf_first']) ? sanitize_text_field($_POST['cf_first']) : '';
    $apellido = isset($_POST['cf_last']) ? sanitize_text_field($_POST['cf_last']) : '';
    $correo  = isset($_POST['cf_email']) ? sanitize_email($_POST['cf_email']) : '';
    $mensaje = isset($_POST['cf_message']) ? sanitize_textarea_field($_POST['cf_message']) : '';
    if (!empty($nombre) && !empty($correo)) {
        if (function_exists('wp_mail')) {
            @wp_mail(get_option('admin_email'), 'Contacto Web Popeyes - ' . $nombre . ' ' . $apellido, "De: {$nombre} {$apellido} ({$correo})\n\n{$mensaje}");
        }
        $sent = true;
    }
}
?>

<?php while (have_posts()) : the_post(); ?>
  <div class="page-banner">
    <h1 class="page-banner-title"><?php the_title(); ?></h1>
  </div>

  <main class="page-container">
    <article id="post-<?php the_ID(); ?>" <?php post_class('page-entry-content'); ?>>
      <?php
        $raw_content = get_the_content();
        the_content();

        $has_wpforms = (strpos($raw_content, '[wpforms') !== false || strpos($raw_content, 'wp:wpforms') !== false);
        if (!$has_wpforms || is_page('contacto')) :
          if (!$has_wpforms) :
      ?>
        <div class="contact-form-card">
          <?php if ($sent) : ?>
            <div class="cf-alert">
              ¡Gracias por contactarnos! Tu mensaje fue enviado correctamente al equipo de Popeyes.
            </div>
          <?php endif; ?>
          <form method="post" action="">
            <div class="cf-group">
              <label class="cf-label">Nombre <span>*</span></label>
              <div class="cf-row">
                <div>
                  <input type="text" name="cf_first" class="cf-input" required>
                  <span class="cf-sublabel">Nombres</span>
                </div>
                <div>
                  <input type="text" name="cf_last" class="cf-input" required>
                  <span class="cf-sublabel">Apellidos</span>
                </div>
              </div>
            </div>

            <div class="cf-group">
              <label class="cf-label" for="cf_email">Correo Electrónico <span>*</span></label>
              <input type="email" id="cf_email" name="cf_email" class="cf-input" required>
            </div>

            <div class="cf-group">
              <label class="cf-label" for="cf_message">Comentario o Mensaje</label>
              <textarea id="cf_message" name="cf_message" class="cf-textarea" required></textarea>
            </div>

            <button type="submit" name="popeyes_cf_submit" value="1" class="cf-submit">Enviar Mensaje</button>
          </form>
        </div>
      <?php
          endif;
        endif;
      ?>
    </article>
  </main>
<?php endwhile; ?>

<?php get_footer(); ?>
