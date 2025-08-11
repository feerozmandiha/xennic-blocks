<?php

namespace Xennic_Blocks;

if ( ! defined( 'ABSPATH' ) ) {
    exit; //جلوگیری از دسترسی مستقیم
}

/**
 * کلاس Autoloader
 * این کلاس مسئول بارگذاری خودکار کلاسها بر اساس نام و مسیر آنها است
 * اگر از Composer استفاده نشود، این کلاس فایلها را به صورت دستی بارگذری می کند
 */

class Autoloader {

    /**
     * ثبت autoload  در  PHP
     */
    public static function register() {
        spl_autoload_register( [ __CLASS__, 'autoload' ] );
}

/**
 * متد autoload
 * @param string $class نام کامل کلاس با namespace
 */
public static function autoload( $class ) {
    //بررسی می کنیم که آیا کلاس در namespace افزونه ما هست یا نه
    $prefix = __NAMESPACE__ . '\\';
    if ( 0 !== strpos( $class, $prefix ) ) {
        return; //اگر نیست کاری انجام نمی دهیم
    }

    //حذف namespace از نام کلاس و تبدیل آن به مسیر فایل

    $relative_class = substr( $class, strlen( $prefix ) );
    $file = XENNCI_BLOCKS_INCLUDES . str_replace( '\\', '/', $relative_class ) . '.php';

    // اگر فایل وجود داشت، آن را require می کنیم.

    if ( file_exists( $file ) ) {
        require $file;
    }
    }
}