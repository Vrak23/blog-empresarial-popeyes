<?php
/**
 * Footer compartido - Popeyes Louisiana Kitchen (Envo Royal Empresarial)
 */
$home_link = function_exists('home_url') ? esc_url(home_url('/')) : './';
$contacto_link = function_exists('home_url') ? esc_url(home_url('/contacto/')) : '#contacto';
$footer_text = function_exists('get_theme_mod')
    ? get_theme_mod('footer_copyright_text', 'Desarrollado por: Rodrigo Daniel Ormeño Llanos')
    : 'Desarrollado por: Rodrigo Daniel Ormeño Llanos';
if (empty(trim($footer_text))) {
    $footer_text = 'Desarrollado por: Rodrigo Daniel Ormeño Llanos';
}
?>
  <footer id="contacto" class="site-footer">
    <ul class="footer-links">
      <li><a href="<?php echo $home_link; ?>">Inicio</a></li>
      <li><a href="<?php echo $home_link; ?>#articulos">Artículos</a></li>
      <li><a href="<?php echo $home_link; ?>#opiniones">Opiniones</a></li>
      <li><a href="<?php echo $contacto_link; ?>">Contacto</a></li>
    </ul>
    <div class="footer-developer">
      <?php echo function_exists('esc_html') ? esc_html($footer_text) : htmlspecialchars($footer_text); ?>
    </div>
    <div class="footer-credits">
      © 2026 <strong>Popeyes Louisiana Kitchen, Inc.</strong> • Portal Empresarial (ID: 001681961 | Bloque: 406)
    </div>
  </footer>

  <?php if (function_exists('wp_footer')) wp_footer(); ?>
</body>
</html>
