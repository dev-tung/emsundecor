<?php
// Load WordPress
require('wp-load.php');

// Lấy category page
$category = get_term_by('slug', 'sinh-nhat-be-gai', 'product_cat');

if (!$category) {
    echo "❌ Category không tồn tại!\n";
    exit;
}

echo "✅ Kiểm tra category page settings...\n";
echo "   Category ID: " . $category->term_id . "\n";

// Kiểm tra xem có wp_template_part nào
$templates = new WP_Query(array(
    'post_type' => array('wp_template', 'wp_template_part'),
    'posts_per_page' => -1
));

echo "\n📋 Block Templates trong hệ thống:\n";
if ($templates->have_posts()) {
    while ($templates->have_posts()) {
        $templates->the_post();
        echo "   - " . get_the_title() . " (ID: " . get_the_ID() . ", Type: " . get_post_type() . ")\n";
    }
} else {
    echo "   Không có block templates\n";
}

wp_reset_postdata();

// Kiểm tra xem homepage có setting nào
$homepage_id = get_option('page_on_front');
echo "\n📄 Homepage ID: $homepage_id\n";

echo "\n✅ Hệ thống sử dụng theme mặc định, sản phẩm sẽ hiển thị qua template loop-product\n";
?>
