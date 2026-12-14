<?php
/**
 * Title: Site brand
 * Slug: arcadestoretheme/site-brand
 * Inserter: no
 */

// First and last words are strong, the ones in the middle stay light.
$words = preg_split('/\s+/', trim(get_bloginfo('name')));
$last  = count($words) - 1;
$name  = '';

foreach ($words as $index => $word) {
  $class = ($index === 0 || $index === $last) ? 'is-strong' : 'is-light';
  $name .= '<span class="' . $class . '">' . esc_html($word) . '</span> ';
}
?>
<!-- wp:group {"className":"site-brand","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group site-brand">
  <!-- wp:html -->
  <a class="site-brand__logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
    <?php echo file_get_contents(get_theme_file_path('assets/images/logo.svg')); ?>
  </a>
  <!-- /wp:html -->
  <!-- wp:html -->
  <a class="site-brand__name" href="<?php echo esc_url(home_url('/')); ?>">
    <?php echo trim($name); ?>
  </a>
  <!-- /wp:html -->
</div>
<!-- /wp:group -->