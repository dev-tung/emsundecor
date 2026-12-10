<?php
/**
 * Fallback template.
 *
 * @package EMSUNDECOR
 */

get_header();
?>
<main id="main-content" class="page-main">
	<div class="site-container page-container">
		<?php 
		// Nếu là product archive, dùng WooCommerce loop
		if ( is_post_type_archive( 'product' ) || is_tax( 'product_cat' ) ) {
			if ( have_posts() ) {
				woocommerce_product_loop_start();
				
				while ( have_posts() ) {
					the_post();
					wc_get_template_part( 'content', 'product' );
				}
				
				woocommerce_product_loop_end();
				woocommerce_pagination();
			} else {
				esc_html_e( 'No products found', 'woocommerce' );
			}
		} else {
			// Cho các page khác
			if ( have_posts() ) {
				while ( have_posts() ) {
					the_post();
					?>
					<article <?php post_class( 'content-card' ); ?>>
						<h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
						<div class="entry-content"><?php the_excerpt(); ?></div>
					</article>
					<?php
				}
			} else {
				echo '<p>' . esc_html__( 'Chưa có nội dung để hiển thị.', 'emsundecor' ) . '</p>';
			}
		}
		?>
	</div>
</main>
<?php
get_footer();
