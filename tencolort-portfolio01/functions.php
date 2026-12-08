<?php

// 最初の設定
function custom_theme_setup() {
  add_theme_support( 'automatic-feed-links' );
  add_theme_support( 'post-thumbnails' );
  add_theme_support( 'title-tag' );
  add_theme_support( 
    'html5', 
    array(
      'search-form',
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
      'style',
      'script'
    ) );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'custom_theme_setup' );


//ファイルの更新日時をバージョンとして取得
function get_file_version($path) {

  $file = get_theme_file_path($path);

  return file_exists($file) ? (string) filemtime($file) : null;

}

//ファイル読み込み
function add_files() {

  // css登録（外部CDNはバージョン指定なし）
  wp_register_style('animate-style', 'https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css', array(), null);
  wp_register_style('slick-style', get_theme_file_uri('/asset/plugin/slick/slick.css'), array(), get_file_version('/asset/plugin/slick/slick.css'));
  wp_register_style('common-style', get_theme_file_uri('/asset/css/style.css'), array(), get_file_version('/asset/css/style.css'));
  wp_register_style('scrollhint-style', 'https://unpkg.com/scroll-hint@latest/css/scroll-hint.css', array(), null);
  
  // 共通CSS
  wp_enqueue_style('animate-style');
  wp_enqueue_style('common-style');

  // ページ固有のCSS
  if ( is_home() || is_front_page() ) {

    wp_enqueue_style('slick-style');
    wp_enqueue_style('top-style', get_theme_file_uri('/asset/css/page/top.css'), array('common-style'), get_file_version('/asset/css/page/top.css'));

  } elseif ( is_post_type_archive('articles') || is_singular('articles') || is_tax('articles_category') || is_tax('articles_tag') || is_tax('articles_pickup') || is_tax('articles_brand') ) {

    wp_enqueue_style('knowhow-style', get_theme_file_uri('/asset/css/page/articles.css'), array('common-style'), get_file_version('/asset/css/page/articles.css'));

  } elseif ( is_page(array('contact','contact-confirmation','contact-thanks')) ) {

    wp_enqueue_style('contact-style', get_theme_file_uri('/asset/css/page/contact.css'), array('common-style'), get_file_version('/asset/css/page/contact.css'));

  } elseif ( is_page(array('interviews-comments','lecture-seminar','management-branding','training-development')) ) {

    wp_enqueue_style('slick-style');
    wp_enqueue_style('scrollhint-style');
    wp_enqueue_style('contact-style', get_theme_file_uri('/asset/css/page/service.css'), array('common-style'), get_file_version('/asset/css/page/service.css'));

  }
  
  // WordPress提供のjquery.jsを読み込まない
  wp_deregister_script('jquery');
  
  // jQueryの読み込み
  wp_enqueue_script( 'jquery', '//code.jquery.com/jquery-3.7.1.min.js', "", NULL, false );
  
  //JS登録
  wp_register_script('wow-script', get_theme_file_uri('/asset/plugin/wow.min.js'), array('jquery'), get_file_version('/asset/plugin/wow.min.js'), true);
  wp_register_script('slick-script', get_theme_file_uri('/asset/plugin/slick/slick.min.js'), array('jquery'), get_file_version('/asset/plugin/slick/slick.min.js'), true);
  wp_register_script('adobe-fonts-script', get_theme_file_uri('/asset/js/adbe-fonts.js'), array('jquery'), get_file_version('/asset/js/adbe-fonts.js'), true);
  wp_register_script('common-script', get_theme_file_uri('/asset/js/common.js'), array('jquery'), get_file_version('/asset/js/common.js'), true);
  wp_register_script('scrollhint-script', 'https://unpkg.com/scroll-hint@latest/js/scroll-hint.min.js', array('jquery'), null, true);

  // 共通のJS
  wp_enqueue_script('adobe-fonts-script');
  wp_enqueue_script('wow-script');
  wp_enqueue_script('common-script');

  //ページ固有のJS
  if ( is_home() || is_front_page() ) {

    wp_enqueue_script('slick-script');
    wp_enqueue_script('top-script', get_theme_file_uri('/asset/js/top.js'), array('common-script'), get_file_version('/asset/js/top.js'), true);

  } elseif ( is_page(array('contact','contact-confirmation'))  ) {

    wp_enqueue_script('form-script', get_theme_file_uri('/asset/js/form.js'), array('common-script'), get_file_version('/asset/js/form.js'), true);
    wp_enqueue_script('form-option-script', get_theme_file_uri('/asset/js/form-option.js'), array('common-script'), get_file_version('/asset/js/form-option.js'), true);

  } elseif ( is_page(array('interviews-comments','lecture-seminar','management-branding','training-development'))  ) {

    wp_enqueue_script('slick-script');
    wp_enqueue_script('scrollhint-script');
    wp_enqueue_script('form-script', get_theme_file_uri('/asset/js/form.js'), array('common-script'), get_file_version('/asset/js/form.js'), true);
    wp_enqueue_script('form-option-script', get_theme_file_uri('/asset/js/form-option.js'), array('common-script'), get_file_version('/asset/js/form-option.js'), true);
    wp_enqueue_script('service-script', get_theme_file_uri('/asset/js/service.js'), array('common-script'), get_file_version('/asset/js/service.js'), true);

  }

}
add_action('wp_enqueue_scripts', 'add_files');

//wp-block-library読み込み停止
function remove_unuse_css() {
  wp_dequeue_style('wp-block-library');
}
add_action( 'wp_enqueue_scripts', 'remove_unuse_css' ,9999);

// /* 各ページ１ページあたりの表示数を変更する */
function my_custom_query_vars($query)
{
  /* @var $query WP_Query */
  if (!is_admin() && $query->is_main_query()) {

    if ( is_post_type_archive('articles') || is_tax('articles_category') || is_tax('articles_tag') || is_tax('articles_pickup') || is_tax('articles_brand') ) {

      $query->set('posts_per_page', 10); //表示したい数

    }

  }

  return $query;

}
add_action('pre_get_posts', 'my_custom_query_vars');