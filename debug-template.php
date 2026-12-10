<?php
// Simulate category page request
$_SERVER['REQUEST_URI'] = '/product-category/sinh-nhat-be-gai/';

// Bootstrap WordPress
require('wp-blog-header.php');

// Check which template is being loaded
global $template, $wp_query;

echo "🔍 Template Detection for /product-category/sinh-nhat-be-gai/\n";
echo "\n📋 Query Information:\n";
echo "   is_tax(): " . (is_tax() ? 'Yes' : 'No') . "\n";
echo "   is_tax('product_cat'): " . (is_tax('product_cat') ? 'Yes' : 'No') . "\n";
echo "   is_archive(): " . (is_archive() ? 'Yes' : 'No') . "\n";
echo "   is_post_type_archive(): " . (is_post_type_archive() ? 'Yes' : 'No') . "\n";
echo "   is_post_type_archive('product'): " . (is_post_type_archive('product') ? 'Yes' : 'No') . "\n";

echo "\n📄 Template File:\n";
echo "   Located at: " . get_theme_file_path(basename($template)) . "\n";
echo "   File: " . basename($template) . "\n";

echo "\n📊 Query Posts:\n";
echo "   Found posts: " . $wp_query->found_posts . "\n";
echo "   Post count: " . $wp_query->post_count . "\n";
echo "   Have posts: " . ($wp_query->have_posts() ? 'Yes' : 'No') . "\n";

if ($wp_query->have_posts()) {
    echo "\n   First 5 posts:\n";
    $i = 0;
    while ($wp_query->have_posts() && $i < 5) {
        $wp_query->the_post();
        echo "   #" . ($i + 1) . ". " . get_the_title() . " (ID: " . get_the_ID() . ")\n";
        $i++;
    }
    wp_reset_postdata();
}
?>
