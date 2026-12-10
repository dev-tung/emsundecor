<?php
/**
 * Template for displaying product category archives
 *
 * @package emsundecor
 */

get_header(); ?>

<div class="site-container">
    <div class="archive-header">
        <h1 class="page-title"><?php woocommerce_page_title(); ?></h1>
        <?php echo term_description(); ?>
    </div>

    <div class="woocommerce-products-wrapper">
        <?php
        if (have_posts()) {
            woocommerce_product_loop_start();
            
            while (have_posts()) {
                the_post();
                wc_get_template_part('content', 'product');
            }
            
            woocommerce_product_loop_end();
            
            // Pagination
            woocommerce_pagination();
        } else {
            esc_html_e('No products found', 'woocommerce');
        }
        ?>
    </div>
</div>

<?php get_footer();
