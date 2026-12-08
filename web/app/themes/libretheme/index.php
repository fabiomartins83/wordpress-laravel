<?php
/**
 * Template principal do tema LibreTheme.
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="app" class="container py-4">
    <exemplo-contador></exemplo-contador>
</div>

<?php wp_footer(); ?>
</body>
</html>
