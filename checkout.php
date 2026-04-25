/* Template Name: Оформление заказа */
get_header();

<?php
// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout_submit'])) {
    $name  = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);
    $items = $_SESSION['cart'];

    if (!empty($items)) {
        // Формируем список товаров
        $product_list = "";
        $total = 0;
        foreach ($items as $id => $qty) {
            $price = get_post_meta($id, '_bike_price', true);
            $sum = $price * $qty;
            $total += $sum;
            $product_list .= get_the_title($id) . " — {$qty} шт. × {$price} ₽ = {$sum} ₽\n";
        }

        // Текст поздравления
        $message = "Спасибо за заказ, $name!\n\nВаш заказ:\n$product_list\nИтого: $total ₽\n\nСкоро с вами свяжемся.";

        // Отправка email
        wp_mail($email, 'Подтверждение заказа велосипедов', $message, "Content-Type: text/plain; charset=UTF-8");

        // Сохраняем заказ в БД (опционально, но полезно)
        global $wpdb;
        $wpdb->insert($wpdb->prefix . 'orders', [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'items' => json_encode($items),
            'total' => $total,
            'date' => current_time('mysql')
        ]);

        // Очищаем корзину
        unset($_SESSION['cart']);

        // Показываем поздравление
        echo "<div class='success-message'><h2>✅ $message</h2></div>";
        get_footer();
        exit;
    }
}

// Если корзина пуста
if (empty($_SESSION['cart'])) {
    echo "<p>Корзина пуста. <a href='/shop'>В магазин</a></p>";
    get_footer();
    exit;
}
?>

<h2>Оформление заказа</h2>
<form method="post">
    <p><input type="text" name="name" placeholder="Ваше имя" required></p>
    <p><input type="email" name="email" placeholder="Email" required></p>
    <p><input type="text" name="phone" placeholder="Телефон" required></p>
    <button type="submit" name="checkout_submit">Заказать</button>
</form>

<?php get_footer();