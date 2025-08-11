<?php
namespace Xennic_Blocks;

if ( ! defined( 'ABSPATH' ) ) {
    exit; //جلوگیری از دسترسی مستقیم
}

/**
 * کلاس Helpers
 * شامل توابع کمکی عمومی که در بخش های مختلف افزونه استفاده می شوند
 * 
 */

class Helpers {

    /**
     * بر گرداندن نسخه فایل برای  cache busting
     * @param string $file_path  مسیر کامل فایل
     * @return string|false نسخه بر اساس زمان ویرایش فایل یا false اگر وجود نداشت
     */

    public static function file_version( $file_path ) {
        if ( file_exists( $file_path ) ) {
            return (string) filemtime( $file_path );
        }
        return false;
    }

    /**
     * پاک سازی slug برای استفاده به عنوان identifier
     * @param string $string متن وردی
     * @return string slug پاکسازی شده
     */

    public static function sanitize_slug( $string ) {
        return sanitize_title( $string );
    }
}