<?php
add_action('after_switch_theme', 'create_orders_table');
function create_orders_table() {
    global $wpdb;
    $table = $wpdb->prefix . 'orders';
    $charset = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255),
        email VARCHAR(255),
        phone VARCHAR(50),
        items TEXT,
        total DECIMAL(10,2),
        date DATETIME
    ) $charset;";
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
?>