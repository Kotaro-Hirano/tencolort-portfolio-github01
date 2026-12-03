<?php //Articles記事一覧 ?>
<div class="archive-list">

    <?php if (have_posts()) : ?>
    <?php while (have_posts()) : the_post(); ?>

        <?php get_template_part( 'template-parts/common', 'slideelement' ); //共通スライド ?>
    
    <?php endwhile; ?>
    <?php endif; ?>

</div>

<div class="pagenation">

    <?php
        $args = array(
        'mid_size' => 3, /* 現在のページの左右に表示するページ数 */
        'prev_text' => '<div class="pagenation-arrow pagenation-arrow--prev"><div class="triangle"><span></span></div></div>', /* 「前へ」にあたるページ用テキスト */
        'next_text' => '<div class="pagenation-arrow pagenation-arrow--next"><div class="triangle"><span></span></div></div>', /* 「次へ」にあたるページ用テキスト */
        'screen_reader_text' => ' ', /* タイトルのテキストを変える */
        );

        the_posts_pagination($args);
    ?>

</div>