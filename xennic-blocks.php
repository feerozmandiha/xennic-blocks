<?php
/**
 * Plugin Name: Xennic Blocks
 * Description: Custom Gutenberg blocks for WordPress
 * Version: 1.0.0
 * Author: Xennic Team
 * Text Domain: xennic-blocks
 * Domain Path: /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; //جلوگیری از دسترسی مستقیم به فایل
}

/**
 * ===================================================
 * ثابت ها (Constants)
 * ========================================
 * این ثابت ها مسیرها و نسخه افزونه را تعریف می کنند تا در همه جا کد از این یک محل مدیریت شوند
 */

//نسخه افزونه
define( 'XENNIC_BLOCKS_VERSION', '1.0.0' );

//مسیر فایل اصلی افزونه
define( 'XENNIC_BLOCKS_FILE', __FILE__ );

//مسیر پوشه افزونه در سرور
define( 'XENNIC_BLOCKS_PATH', plugin_dir_path( XENNIC_BLOCKS_FILE ) );

//نام دایرکتوری افزونه
define( 'XENNIC_BLOCKS_DIR',plugin_basename( dirname( XENNIC_BLOCKS_FILE ) ) );

// آدرس URL افزونه
define( 'XENNCI_BLOCKS_URL', plugin_dir_url( XENNIC_BLOCKS_FILE ) );

//مسیر پوشه includes
define( 'XENNCI_BLOCKS_INCLUDES', XENNIC_BLOCKS_PATH . 'includes/' );

//مسیر پوشه build
define( 'XENNIC_BLOCKS_BUILD', XENNIC_BLOCKS_PATH . 'build/' );

// مسیر پوشه src
define( 'XENNIC_BLOCKS_SRC', XENNIC_BLOCKS_PATH . 'src/' );

//مسیر پوشه زبانها
define( 'XENNIC_BLOCKS_LANG', XENNIC_BLOCKS_PATH . 'languages/' );

/**
 * ==============================
 * بار گذاری کلاس ها autolaad
 * ==============================
 * ابتدا بررسی می کنیم اگر composer استفاده شده باشد, autoload آن را لود کنیم.
 * در غیر این صورت از autoloader اختصاصی افزونه استفاده می کنیم.
 */

if ( file_exists( XENNIC_BLOCKS_PATH . 'vendor/autoload.php' ) ) {
    require_once XENNIC_BLOCKS_PATH . 'vendor/autoload.php';
} else {
    require_once XENNCI_BLOCKS_INCLUDES . 'Autoloader.php';
    \Xennic_Blocks\Autoloader::register();
}

/**
 * ==========================================
 * راه اندازی افزونه
 * ==========================================
 * وقتی همه افزونه ها لود شدند. کلاس اصلی افزونه اجرا می شود.
 */

add_action( 'plugins_loaded', function() {
    \Xennic_Blocks\Plugin::instance();
});