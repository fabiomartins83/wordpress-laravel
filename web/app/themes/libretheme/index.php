<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
  <main class="container py-4">
    <div id="libretheme-vue-app"></div>
  </main>
  <?php wp_footer(); ?>
</body>
</html>