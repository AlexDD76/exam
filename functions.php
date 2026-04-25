<?php
add_action('init', 'start_session_cart');
function start_session_cart() {
    if (!session_id()) session_start();
}

add_action('init', 'handle_cart_actions');
function handle_cart_actions() {
    // Добавление
    if (isset($_POST['add_to_cart'])) {
        $id = intval($_POST['add_to_cart']);
        if (!isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] = 0;
        $_SESSION['cart'][$id]++;
        wp_redirect($_SERVER['HTTP_REFERER']);
        exit;
    }
    // Удаление
    if (isset($_GET['remove_from_cart'])) {
        $id = intval($_GET['remove_from_cart']);
        unset($_SESSION['cart'][$id]);
        wp_redirect(remove_query_arg('remove_from_cart'));
        exit;
    }
    // Изменение количества
    if (isset($_POST['update_cart'])) {
        foreach ($_POST['qty'] as $id => $qty) {
            if ($qty <= 0) unset($_SESSION['cart'][$id]);
            else $_SESSION['cart'][$id] = intval($qty);
        }
        wp_redirect($_SERVER['HTTP_REFERER']);
        exit;
    }
}

add_action('init', 'create_bike_post_type');
function create_bike_post_type() {
    register_post_type('bike', [
        'labels' => [
            'name' => 'Велосипеды',
            'singular_name' => 'Велосипед'
        ],
        'public' => true,
        'has_archive' => false,
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'menu_icon' => 'dashicons-bike'
    ]);
}

?>