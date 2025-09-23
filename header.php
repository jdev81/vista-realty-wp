<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="header" role="banner">
    <div class="container">
        <div class="header-content">
            <?php if (has_custom_logo()) : ?>
                <div class="site-logo">
                    <?php the_custom_logo(); ?>
                </div>
            <?php else : ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-title" rel="home">
                    <?php bloginfo('name'); ?>
                </a>
            <?php endif; ?>
            
            <?php mrl_primary_nav(); ?>
        </div>
    </div>
</header>

<main id="main" class="site-main" role="main">