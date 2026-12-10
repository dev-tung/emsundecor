<?php
// Load WordPress
require('wp-load.php');

// Lấy category ID
$category = get_term_by('slug', 'sinh-nhat-be-gai', 'product_cat');
if (!$category) {
    echo "❌ Category 'sinh-nhat-be-gai' không tồn tại!\n";
    exit;
}

$category_id = $category->term_id;
echo "✅ Found category: {$category->name} (ID: $category_id)\n\n";

// Folder chứa hình ảnh
$images_folder = '/var/www/html/wp-content/uploads/product-category/sinh-nhat-be-gai';

if (!is_dir($images_folder)) {
    echo "❌ Folder không tồn tại: $images_folder\n";
    exit;
}

// Lấy danh sách file hình ảnh
$images = glob($images_folder . '/*.{jpg,jpeg,png,gif}', GLOB_BRACE);
if (empty($images)) {
    echo "❌ Không tìm thấy hình ảnh nào!\n";
    exit;
}

echo "📸 Tìm thấy " . count($images) . " hình ảnh\n\n";

$created_count = 0;

foreach ($images as $key => $image_path) {
    $image_name = basename($image_path);
    $image_url = '/wp-content/uploads/product-category/sinh-nhat-be-gai/' . $image_name;
    
    // Tạo tên sản phẩm từ tên file
    $product_name = 'Sản phẩm Sinh nhật bé gái #' . ($key + 1);
    
    // Tạo WooCommerce product
    $product = new WC_Product_Simple();
    $product->set_name($product_name);
    $product->set_description('Sản phẩm trang trí sinh nhật bé gái');
    $product->set_short_description('Sản phẩm trang trí sinh nhật cho bé gái');
    $product->set_price(99000); // Giá mặc định
    $product->set_regular_price(99000);
    $product->set_stock_quantity(10);
    $product->set_manage_stock(true);
    $product->set_status('publish');
    
    // Set category
    $product->set_category_ids(array($category_id));
    
    // Upload hình ảnh lên media library
    $attachment_id = attach_image($image_path, $product_name);
    if ($attachment_id) {
        $product->set_image_id($attachment_id);
    }
    
    // Lưu product
    $product_id = $product->save();
    
    if ($product_id) {
        echo "✅ Tạo sản phẩm #" . ($key + 1) . ": $product_name (ID: $product_id)\n";
        $created_count++;
    } else {
        echo "❌ Lỗi tạo sản phẩm: $product_name\n";
    }
}

echo "\n" . str_repeat("=", 50) . "\n";
echo "🎉 Hoàn tất! Tạo được $created_count sản phẩm\n";
echo str_repeat("=", 50) . "\n";

/**
 * Upload hình ảnh vào media library
 */
function attach_image($image_path, $product_name) {
    // Tải hình ảnh từ file
    $file = wp_upload_bits(
        basename($image_path),
        null,
        file_get_contents($image_path)
    );
    
    if (!empty($file['error'])) {
        return false;
    }
    
    // Tạo attachment
    $attachment = array(
        'post_mime_type' => wp_check_filetype($file['file'])['type'],
        'post_title' => sanitize_file_name($product_name),
        'post_content' => '',
        'post_status' => 'inherit'
    );
    
    $attachment_id = wp_insert_attachment($attachment, $file['file']);
    
    if (!is_wp_error($attachment_id)) {
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        $attach_data = wp_generate_attachment_metadata($attachment_id, $file['file']);
        wp_update_attachment_metadata($attachment_id, $attach_data);
        return $attachment_id;
    }
    
    return false;
}
?>
