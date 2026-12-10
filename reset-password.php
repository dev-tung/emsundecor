<?php
// Load WordPress
require('wp-load.php');

$user_id = 1;
$new_password = 'admin123456';

wp_set_password($new_password, $user_id);

echo "✅ Password reset successfully!\n";
echo "Username: emsunadmin\n";
echo "Password: admin123456\n";
?>
