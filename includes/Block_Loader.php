<?php
namespace Xennic_Blocks;

use Gutenberg_Templates\Inc\Traits\Helper;

if ( ! defined( 'ABSPATH' ) ) {
    exit; //جلوگیری از دسترسی مستقیم

}

/**
 * کلاس Block_Loader
 * مدیریت ثبت و بارگذاری بلوک ها بهصورت خودکار
 */

class Block_Loader {

    /**
     * ثبت همه بلوک ها
     * این متد پوشه build/blocks را بررسی کرده و تمام بلوک هایی که  block.json دارند را ثبت می کند.
     */

    public static function register_blocks() {
        $blocks_dir = trailingslashit( XENNIC_BLOCKS_BUILD ) . 'blocks/';

        // اگر پوشه build/blocks  وجود ندارد، کاری انجام نده

        if ( ! is_dir( $blocks_dir ) ) {
            return;
        }

        // پیدا کردن همه پوشه ها داخل build/blocks
        $blocks = glob( $blocks_dir . '*' , GLOB_ONLYDIR );
        if ( empty( $blocks ) ) {
            return;
        }

        foreach ( $blocks as $block_path ) {
            $block_json = trailingslashit( $block_path ) . 'block.json';
            //اگر فایل  block.json  وجود نداشت، رد شو
            if ( ! file_exists( $block_json ) ) {
                continue;
            }

            // ثبت بلوک بر اساس metadata
            register_block_type_from_metadata( $block_path );

            //ثبت دارایی های اختصاصی بلوک (اختیاری)
            self::maybe_register_block_assets( $block_path );
        }
    }

    /**
     * ثبت دارایی های اختصاصی یک بلوک (JS/CSS)
     * @param string $block_path مسیر پوشه بلوک
     * 
     */

    protected static function maybe_register_block_assets( $block_path ) {
        $slug = basename( $block_path );
        $asset_file = $block_path . '/index.asset.php';
        $editor_js  = $block_path . '/editor.js';
        $view_js    = $block_path . '/view.js';
        $editor_css = $block_path . '/editor.css';
        $style_css  = $block_path . '/style.css';

        // ثبت اسکریپت ویرایشگر
        if ( file_exists( $editor_js )  ) {
            
            wp_register_script(
                "xennic-{$slug}-editor",
                XENNIC_BLOCKS_URL . "blocks/{$slug}/editor.js",
                ['wp-blocks', 'wp-element', 'wp-i18n' ],
                Helpers::file_version( $editor_js ),
                true
            );
        }

        //ثبت استایل ویرایشگر
        if ( file_exists( $editor_css ) ) {
            wp_register_style(
                "xennic-{$slug}-editor",
                XENNIC_BLOCKS_URL . "blocks/{$slug}/editor.css",
                [ 'wp-edit-blocks' ],
                Helpers::file_version( $editor_css )
            );
        }

        // ثبت استایل فرانت اند
        if ( file_exists( $style_css ) ) {
            wp_register_style(
                "xennic-{$slug}-style",
                XENNIC_BLOCKS_URL . "blocks/{$slug}/style.css",
                [],
                Helpers::file_version( $style_css )
            );
        }

        // ثبت اسکریپت فرانت اند (اختیاری)
        if ( file_exists( $view_js ) ) {
            wp_register_script(
                "xennic-{$slug}-view",
                XENNIC_BLOCKS_URL . "blocks/{$slug}/view.js",
                [],
                Helpers::file_version( $view_js ),
                true
            );
        }
    }

    /**
     * بارگذاری دارایی های فرانت اند در صورت وجود بلوک در صفحه
     */

    public static function maybe_enqueue_frontend_assets() {
        if ( is_singular() ) {
            global $post;
            if( empty( $post ) ) {
                return;
            }

            $blocks_dir = trailingslashit( XENNIC_BLOCKS_BUILD ) . 'blocks/';
            $blocks = glob( $blocks_dir . '*', GLOB_ONLYDIR );

            if ( empty( $blocks ) ) {
                return;
            }

            foreach ( $blocks as $block_path ) {
                $slug = basename( $block_path );
                $block_name = "xennic/{$slug}";

                if ( has_block( $block_name, $post ) ) {
                    if ( wp_style_is( "xennic-{$slug}-style", 'registered' ) && ! wp_style_is( "xennic-{$slug}-style", 'enqueued' )) {
                        wp_enqueue_style( "xennic-{$slug}-style" );
                    }
                    if ( wp_script_is( "xennic-{$slug}-view", 'registered' ) && ! wp_script_is( "xennic-{$slug}-view", 'enqueued' ) ) {
                        wp_enqueue_script( "xennic-{$slug}-view" );
                    }
                }
            }
        }
    }
}