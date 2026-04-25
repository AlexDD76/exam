/* Template Name: Корзина */
get_header(); ?>

<h1>Корзина</h1>

<?php if (empty($_SESSION['cart'])): ?>
    <p>Корзина пуста</p>
<?php else: ?>
    <form method="post">
        <table>
            <tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th><th></th></tr>
            <?php $total = 0;
            foreach ($_SESSION['cart'] as $id => $qty):
                $price = get_post_meta($id, '_bike_price', true);
                $sum = $price * $qty;
                $total += $sum;
            ?>
                <tr>
                    <td><?php echo get_the_title($id); ?></td>
                    <td><?php echo $price; ?> ₽</td>
                    <td><input type="number" name="qty[<?php echo $id; ?>]" value="<?php echo $qty; ?>" min="0"></td>
                    <td><?php echo $sum; ?> ₽</td>
                    <td><a href="?remove_from_cart=<?php echo $id; ?>">Удалить</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
        <p><strong>Итого: <?php echo $total; ?> ₽</strong></p>
        <button type="submit" name="update_cart">Обновить корзину</button>
        <a href="/checkout">Оформить заказ</a>
    </form>
<?php endif; ?>

<?php get_footer();