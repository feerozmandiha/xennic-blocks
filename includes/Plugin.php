<?php
namespace Xennic_Blocks;

if ( ! defined( 'ABSPATH' ) ) {
    exit; //جلوگیری ازدسترسی مستقیم
}

/**
 * کلاس اصلی افزونه
 * این کلاس به صورت Singleton ساخته شده تا فقط یک بار اجرا شود.
 */

class Plugin {

    /**
     * نگهداری  instance کلاس
     * @var Plugin|null
     */

    private static $instance = null;

    /**
     * سازنده کلاس
     * این متد  private  است تا از ساخت مستقیم شیئ جلوگیری کند
     */

    private function __construct() {
        $this->load_textdomain();   // بارگذاری ترجمه ها
        $this->load_dependencies(); //بارگذاری کلاسهای مورد نیاز
        $this->init_hooks();        //ثبت هوک ها
    }
    
    /**
     * متد Singleton برای گرفتن instance
     * @return Plugin
     */

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
    }
    return self::$instance;
        
    }

    /**
     * بارگذاری فایلهای ترجمه
     */
    private function load_textdomain() {
        load_plugin_textdomain(
            'xennic-blocks', //text domain
            false,
            XENNIC_BLOCKS_DIR . '/languages' // مسیر فایل ترجمه
        );
        
    }

    /**
     * بار گذاری کلاس ها و فایل های وابسته
     */
    private function load_dependencies() {
        require_once XENNCI_BLOCKS_INCLUDES . 'Helpers.php';
        require_once XENNCI_BLOCKS_INCLUDES . 'Security.php';
        require_once XENNCI_BLOCKS_INCLUDES . 'Block_Loader.php';
        require_once XENNCI_BLOCKS_INCLUDES . 'Category.php';
    }

    /**
     * ثبت هوک ها و فیلترها
     */

    private function init_hooks() {
        //ثبت همه بلوک ها
        add_action( 'init', [ 'Xennic_Blocks\\Block_Loader', 'register_blocks' ] );

        //لود دارایی های فرانت اند در صورت نیاز
        add_action( 'wp_enqueue_scripts', [ 'Xennic_Blocks\\Block_Loader', 'maybe_enqueue_frontend_assets' ] );
    }
}