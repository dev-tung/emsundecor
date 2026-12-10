<?php
// Load WordPress
require('wp-load.php');

// Simulate being on category page
$term = get_term_by('slug', 'sinh-nhat-be-gai', 'product_cat');

if (!$term) {
    echo "❌ Term not found\n";
    exit;
}

// Set up the global query
$GLOBALS['wp_query'] = new WP_Query(array(
    'post_type' => 'product',
    'tax_query' => array(
        array(
            'taxonomy' => 'product_cat',
            'field' => 'term_id',
            'terms' => $term->term_id
        )
    ),
    'posts_per_page' => -1
));

echo "✅ Query set up\n";
echo "   Found posts: " . $GLOBALS['wp_query']->found_posts . "\n";
echo "   Post count: " . $GLOBALS['wp_query']->post_count . "\n";
echo "   Have posts: " . ($GLOBALS['wp_query']->have_posts() ? 'Yes' : 'No') . "\n\n";

if ($GLOBALS['wp_query']->have_posts()) {
    echo "📋 Products:\n";
    $i = 1;
    while ($GLOBALS['wp_query']->have_posts()) {
        $GLOBALS['wp_query']->the_post();
        echo "#$i. " . get_the_title() . " (ID: " . get_the_ID() . ")\n";
        $i++;
    }
} else {
    echo "❌ No products found in query\n";
}

wp_reset_postdata();
?>
