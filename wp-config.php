<?php
/**
 * Основные параметры WordPress.
 *
 * Скрипт для создания wp-config.php использует этот файл в процессе
 * установки. Необязательно использовать веб-интерфейс, можно
 * скопировать файл в "wp-config.php" и заполнить значения вручную.
 *
 * Этот файл содержит следующие параметры:
 *
 * * Настройки MySQL
 * * Секретные ключи
 * * Префикс таблиц базы данных
 * * ABSPATH
 *
 * @link https://ru.wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Параметры MySQL: Эту информацию можно получить у вашего хостинг-провайдера ** //
/** Имя базы данных для WordPress */
define( 'DB_NAME', 'exam' );

/** Имя пользователя MySQL */
define( 'DB_USER', 'root' );

/** Пароль к базе данных MySQL */
define( 'DB_PASSWORD', '' );

/** Имя сервера MySQL */
define( 'DB_HOST', 'localhost' );

/** Кодировка базы данных для создания таблиц. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Схема сопоставления. Не меняйте, если не уверены. */
define( 'DB_COLLATE', '' );

/**#@+
 * Уникальные ключи и соли для аутентификации.
 *
 * Смените значение каждой константы на уникальную фразу.
 * Можно сгенерировать их с помощью {@link https://api.wordpress.org/secret-key/1.1/salt/ сервиса ключей на WordPress.org}
 * Можно изменить их, чтобы сделать существующие файлы cookies недействительными. Пользователям потребуется авторизоваться снова.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'vV? ,D NH, ~=Ax$85?}x{r6TpzSAWj>zEM8@?ZBU6fJJ=/S{.^_wER9plt1jFT,' );
define( 'SECURE_AUTH_KEY',  '&1J@GQ8D.J=r(oB<=~(iR.P}mpL}7H`@Lhfwt{lt7e7FcwO=A{7[;p/8iHI,Bo8m' );
define( 'LOGGED_IN_KEY',    'MC:dg[TW/=66;0Dxm- 5Pf=MfzBd3i=b}BS,X#koax+.4vn]Q 0xHVqge*1Qs!EO' );
define( 'NONCE_KEY',        '~N1xBX)_KB%tuv?_*&+Q.hO,g2)pw)EH~Lvcq+2sf?mr0pm)0=vifuv+~`Zri^P/' );
define( 'AUTH_SALT',        'V4`8=Z4$>Y,+jf-n;w`=C*aSJ`e}Gw{(k*IcMne3O/<mQh74%D*-%7yy}dU!59>p' );
define( 'SECURE_AUTH_SALT', '(#]BTC@zDlX>5*Enk~wXq=G`pL=G+D#h3EnJ(/mR219}N81@x$eX1u{~V]hX*]LI' );
define( 'LOGGED_IN_SALT',   'n%E4g;)d3sgxLVff^Q@TynV4`2a;V:/J[-~6Xrr-P6+B+mE87Fnv.ROdPAk-ki=P' );
define( 'NONCE_SALT',       's~V:OJ0YXACG+RW?=KU29S`NV[D6]+/oQsrUH  NOIfbs-Xk~x8$l,r~ St=4H/7' );

/**#@-*/

/**
 * Префикс таблиц в базе данных WordPress.
 *
 * Можно установить несколько сайтов в одну базу данных, если использовать
 * разные префиксы. Пожалуйста, указывайте только цифры, буквы и знак подчеркивания.
 */
$table_prefix = 'wp_';

/**
 * Для разработчиков: Режим отладки WordPress.
 *
 * Измените это значение на true, чтобы включить отображение уведомлений при разработке.
 * Разработчикам плагинов и тем настоятельно рекомендуется использовать WP_DEBUG
 * в своём рабочем окружении.
 *
 * Информацию о других отладочных константах можно найти в документации.
 *
 * @link https://ru.wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Это всё, дальше не редактируем. Успехов! */

/** Абсолютный путь к директории WordPress. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Инициализирует переменные WordPress и подключает файлы. */
require_once ABSPATH . 'wp-settings.php';
