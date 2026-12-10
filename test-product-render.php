<?php
// Load WordPress
require('wp-load.php');

// Get a product
$product_id = 29;
$product = wc_get_product($product_id);

if (!$product) {
    echo "❌ Product not found\n";
    exit;
}

echo "✅ Product found: " . $product->get_title() . "\n";
echo "   ID: " . $product->get_id() . "\n";
echo "   URL: " . get_permalink($product_id) . "\n";
echo "   Image ID: " . $product->get_image_id() . "\n";
echo "   Price: " . $product->get_price() . "\n\n";

// Try to get the template content
echo "🔍 Attempting to render product via wc_get_template_part...\n";
setup_postdata($product_id);

// Output the template
ob_start();
wc_get_template_part('content', 'product');
$output = ob_get_clean();

if (empty($output)) {
    echo "❌ Template returned empty output\n";
} else {
    echo "✅ Template output length: " . strlen($output) . " characters\n";
    echo "\nFirst 500 characters:\n";
    echo substr($output, 0, 500) . "\n";
}
?>
