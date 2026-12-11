<?php
/**
 * Estrutura global de HTML e <body> independente do tema ativo.
 */

if (!defined('ABSPATH')) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class('d-flex flex-column min-vh-100 bg-body'); ?>>
<?php wp_body_open(); ?>

<div id="app" data-vue-app class="d-flex flex-column flex-grow-1">
    <!-- Cabeçalho Global -->
    <header class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="<?php echo esc_url(home_url('/')); ?>">
                <?php bloginfo('name'); ?>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarGlobal" aria-controls="navbarGlobal" aria-expanded="false" aria-label="Alternar navegação">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarGlobal">
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'navbar-nav ms-auto mb-2 mb-lg-0',
                    'fallback_cb'    => static function (): void {
                        echo '<ul class="navbar-nav ms-auto"><li class="nav-item"><a class="nav-link" href="' . esc_url(home_url('/')) . '">Início</a></li></ul>';
                    },
                ]);
                ?>
            </div>
        </div>
    </header>

    <!-- Corpo Principal da Página -->
    <main id="primary" class="flex-grow-1 py-4">
        <div class="container">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class('mb-4'); ?>>
                        <?php if (!is_front_page()) : ?>
                            <header class="mb-4 pb-2 border-bottom">
                                <h1 class="h2 mb-1"><?php the_title(); ?></h1>
                            </header>
                        <?php endif; ?>

                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="alert alert-warning" role="alert">
                    Conteúdo não encontrado.
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Rodapé Global -->
    <footer class="bg-light border-top py-3 mt-auto">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-muted small">
            <span>© <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?></span>
            <span>Estrutura global independente de tema</span>
        </div>
    </footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
