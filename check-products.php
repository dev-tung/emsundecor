<?php
// Load WordPress
require('wp-load.php');

echo "🔄 Flushing rewrite rules...\n";
flush_rewrite_rules(false);
echo "✅ Rewrite rules flushed!\n\n";

// Kiểm tra category
$category = get_term_by('slug', 'sinh-nhat-be-gai', 'product_cat');
if (!$category) {
    echo "❌ Category không tồn tại!\n";
    exit;
}

echo "✅ Category found: {$category->name} (ID: {$category->term_id})\n";
echo "   URL: " . get_term_link($category) . "\n\n";

// Kiểm tra sản phẩm trong category
$args = array(
    'post_type' => 'product',
    'tax_query' => array(
        array(
            'taxonomy' => 'product_cat',
            'field' => 'slug',
            'terms' => 'sinh-nhat-be-gai'
        )
    ),
    'posts_per_page' => -1
);

$products = new WP_Query($args);

echo "📦 Tổng sản phẩm: " . $products->found_posts . "\n";

if ($products->have_posts()) {
    echo "\n📋 Danh sách sản phẩm:\n";
    echo str_repeat("-", 50) . "\n";
    
    $i = 1;
    while ($products->have_posts()) {
        $products->the_post();
        $product = wc_get_product(get_the_ID());
        
        echo "#$i. " . get_the_title() . " (ID: " . get_the_ID() . ")\n";
        echo "    URL: " . get_permalink() . "\n";
        echo "    Giá: " . $product->get_price_html() . "\n";
        
        $i++;
    }
    
    echo str_repeat("-", 50) . "\n";
    echo "\n✅ Có " . $products->found_posts . " sản phẩm trong category này!\n";
} else {
    echo "\n❌ Không tìm thấy sản phẩm nào trong category này!\n";
}

wp_reset_postdata();
?>
