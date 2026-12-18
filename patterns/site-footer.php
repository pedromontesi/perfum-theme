<?php
/**
 * Title: Site footer
 * Slug: arcadestoretheme/site-footer
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"footer","className":"site-footer"} -->
<footer class="wp-block-group site-footer">
  <!-- wp:html -->
  <div class="site-footer__columns">
    <div class="site-footer__column">
      <h2 class="site-footer__title">Redes sociais</h2>
      <ul class="site-footer__list">
        <li><a href="https://x.com/tailandesasrio" target="_blank" >X</a></li>
        <li><a href="#">Instagram</a></li>
      </ul>
    </div>

    <div class="site-footer__column">
      <h2 class="site-footer__title">Suporte</h2>
      <ul class="site-footer__list">
        <li><a href="#">WhatsApp</a></li>
        <li><a href="mailto:suporte@tailandesasdorio.com.br">E-mail</a></li>
      </ul>
    </div>
  </div>
  <!-- /wp:html -->

  <!-- wp:paragraph -->
  <p>© <?php echo esc_html(get_bloginfo('name')); ?> - <?php echo esc_html(wp_date('Y')); ?></p>
  <!-- /wp:paragraph -->
</footer>
<!-- /wp:group -->
