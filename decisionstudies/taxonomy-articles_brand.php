<?php get_header(); ?>

<?php

    // メインビジュアル
    get_template_part(
        'template-parts/common', 
        'lowmv', 
        array(
            'class_mv' => 'common-mv--verticaltitle',
            'pagetitle_jp' => '記事・コラム',
            'pagetitle_en'  => 'Articles',
        )
    );

?>

<div class="maincontents">

    <div class="contentsline">

        <div class="archive-titleline archive-titleline--brand">

            <?php $tagname = get_queried_object();//カテゴリスラッグ取得?>
            <?php if($tagname->slug == 'craftart'): ?>
            
                <h2 class="archive-title">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_craftart_black.svg" alt="CRAFT art">

                </h2>

                <?php elseif($tagname->slug == 'kodatebunjosoken'): ?>

                <h2 class="archive-title">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_kodate_black.svg" alt="戸建分譲総研">

                </h2>

                <?php elseif($tagname->slug == 'senoise'): ?>

                <h2 class="archive-title">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_senoise_black.svg" alt="SENOISE">

                </h2>

                <?php elseif($tagname->slug == 'budbrand'): ?>

                <h2 class="archive-title">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_budbrand_black.svg" alt="bud brand">

                </h2>

                <?php endif; ?>

        </div>

        <?php get_template_part( 'template-parts/articles', 'archivelist' ); //記事一覧 ?>

    </div>

    <?php get_template_part( 'template-parts/articles', 'submenu' ); //サブメニュー ?>

</div>

<?php get_template_part('template-parts/section-contact'); //SECTION CONTACT ?>

<?php get_footer(); ?>