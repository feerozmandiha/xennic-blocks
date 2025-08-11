<?php

namespace Xennic_Blocks;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // جلوگیری از دسترسی مستقیم

}

/**
 * کلاس Category
 * ثبت دسته بندی سفارشی برای بلوک های افزونه
 */

class Category {

    /**
     * سازنده کلاس
     * ثبت فیلتر برای افزودن دسته بندی سفارشی
     */

    public function __construct() {
        add_filter( 'block_categories_all', [$this, 'register_category' ], 10, 2 );
    }
    
    /**
     * افزودن دسته بندی جدید به گوتنبرگ
     * @param array $categories دسته بندی های موجود
     * @param WP_Post $post  پست جاری
     * @return array
     */

    public function register_category( $categories, $post ) {

        //بررسی اینکه آیا دسته بندی"xennic-blocks" قبلا ثبت شده یا نه
        $exists = false;
        foreach( $categories as $cat ) {
            if ( isset( $cat['slug'] ) && $cat['slug'] === 'xennic-blocks' ) {
                $exists = true;
                break;
            }
        }

        // اگر دسته بندی از قبل وجود ندارد،اضافه کن
        if ( ! $exists ) {
            array_unshift(
                $categories,
                [
                    'slug'  => 'xennic-blocks',
                    'title' => __( 'Xennic Blocks', 'xennic-blocks' ),
                    'icon'  => null //می توان در آینده یک آیکون SVG هم اضافه کرد
                ]
                );
        }
        return $categories;
    }
}