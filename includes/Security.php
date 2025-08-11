<?php
namespace Xennic_Blocks;

if ( ! defined( 'ABSPATH' ) ) {
    exit; //جلوگیری از دسترسی مستقیم
}

/**
 * کلاس Security
 * شامل توابع مربوط به امنیت nonce و بررسی مجوزهای کاربر
 */

class
 Security {

    /**
     * بررسی nonceبرای درخواست های AJAX
     * @param string $nonce مقدار nonce ارسال شده
     * @param string $action نام اکشن مرتبط
     */

    public static function verify_ajax_nonce( $nonce, $action = 'xennic_nonce' ) {
        if ( ! isset($nonce ) || ! wp_verify_nonce($nonce, $action) ) {
            wp_send_json_error(
                [ 'message' => __( 'Invalid securite token.', 'xennic-blocks' ) ],
                403
            );
            wp_die();
        }
    }

    /**
     * بررسی دسترسی کاربر برای ویرایش پست ها
     * @return bool
     */
    public static function current_user_can_edit() {
        return current_user_can('edit_posts' );
    }
 }