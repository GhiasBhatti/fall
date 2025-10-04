<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container">
        <div class="header-content">
            <div class="header-logo">
                <a href="<?php echo esc_url(home_url('/')); ?>"><strong>FALLIMO</strong></a>
            </div>
            <nav class="header-nav">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                <a href="<?php echo esc_url(home_url('/fleet')); ?>">Fleet</a>
                <a href="<?php echo esc_url(home_url('/services')); ?>">Services</a>
                <a href="<?php echo esc_url(home_url('/reviews')); ?>">Reviews</a>
            </nav>
            <div class="header-cta">
                <a href="tel:8007010024" class="phone-link">📞 800-701-0024</a>
                <a href="#quote" class="cta-button">Get Quote</a>
            </div>
            <button class="mobile-menu-toggle" onclick="document.querySelector('.mobile-menu').classList.toggle('active'); this.textContent = this.textContent === '☰' ? '✕' : '☰';">☰</button>
        </div>
    </div>
</header>

<div class="mobile-menu">
    <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
    <a href="<?php echo esc_url(home_url('/fleet')); ?>">Fleet</a>
    <a href="<?php echo esc_url(home_url('/services')); ?>">Services</a>
    <a href="<?php echo esc_url(home_url('/reviews')); ?>">Reviews</a>
    <a href="tel:8007010024">📞 800-701-0024</a>
    <a href="#quote" class="cta-button">Get Quote</a>
</div>
