<?php
/**
 * Front to the WordPress application. This file doesn't do anything, but loads
 * wp-blog-header.php which does and tells WordPress to load the theme.
 *
 * @package WordPress
 */

/**
 * Tells WordPress to load the WordPress theme and output it.
 *
 * @var bool
 */
define( 'WP_USE_THEMES', true );

/** Loads the WordPress Environment and Template */
require __DIR__ . '/wp-blog-header.php';
?>

<h1>Велосипеды</h1>

<?php
$bikes = new WP_Query(['post_type' => 'bike', 'posts_per_page' => -1]);
while($bikes->have_posts()) : $bikes->the_post();
    $price = get_post_meta(get_the_ID(), '_bike_price', true);
    ?>
    <div class="bike-item">
        <h3><?php the_title(); ?></h3>
        <?php the_post_thumbnail('medium'); ?>
        <p><?php echo get_the_excerpt(); ?></p>
        <p>Цена: <?php echo $price; ?> ₽</p>
        <form method="post" action="">
            <input type="hidden" name="add_to_cart" value="<?php echo get_the_ID(); ?>">
            <button type="submit">В корзину</button>
        </form>
    </div>
<?php endwhile; wp_reset_postdata(); ?>

<?php get_footer(); ?>