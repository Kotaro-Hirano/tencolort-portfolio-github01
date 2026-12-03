<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0,user-scalable=yes">
  <meta name="format-detection" content="telephone=no">
  <title><?php if(is_front_page() || is_home()) {echo get_bloginfo('name'); } else { echo wp_title(''); } ?></title>
  <!-- <link rel="shortcut icon" href="<?php echo get_template_directory_uri(); ?>/asset/img/favicon.ico"> -->

  <!--SVG読み込み-->
  <?php include_once("asset/img/all_svg.svg"); ?>

  <?php

    //スラッグ取得（bodyタグにid付与）
    global $body_id; //id用

    if(empty(get_post_type_object(get_post_type())->name)){

      $body_id = get_query_var('post_type');

    } else {

      $body_id = esc_html(get_post_type_object(get_post_type())->name);

    }
	
    global $post;//class用
    global $slug;

    if(empty($post->post_name)){

      $slug = '';

    } else {

      $slug = $post->post_name;

    }

  ?>
  <?php wp_head(); ?>

</head>

<body id="<?php echo($body_id); ?>" <?php body_class($slug); ?>>

  <div id="container">

    <header class="">

      <div class="header-main">

        <div class="header-main-logo">

          <h1>

            <a href="<?php echo esc_url(home_url()); ?>">

              <figure>

                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_whitecolor.svg" alt="決断学 DECISION STUDIES">

              </figure>

            </a>

          </h1>

        </div>

        <div class="header-main-link">

          <?php

            //メインメニュー
            get_template_part('template-parts/mainmenu');

          ?>

          <div class="header-main-menubtn">

            <button id="menu-button" type="button" class="menu-button" aria-labelledby="menuButtonLabel">
              <span class="menu-button__line"></span>
            </button>

          </div>

        </div>

      </div>

      <div class="header-nav">

        <div class="header-nav-inner">

          <div class="header-nav-inner-bk">

            <figure>

              <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/menu_bk.jpg" alt="">

            </figure>

          </div>

          <?php

            //メインメニュー
            get_template_part('template-parts/mainmenu');

          ?>

        </div>

      </div>

    </header>

    <main>