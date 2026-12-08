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
            <?php if($tagname->slug == 'branda'): ?>
            
                <h2 class="archive-title">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_branda_black.svg" alt="BRAND A">

                </h2>

                <?php elseif($tagname->slug == 'brandb'): ?>

                <h2 class="archive-title">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_brandb_black.svg" alt="BRAND B">

                </h2>

                <?php elseif($tagname->slug == 'brandc'): ?>

                <h2 class="archive-title">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_brandc_black.svg" alt="BRAND C">

                </h2>

                <?php elseif($tagname->slug == 'brandd'): ?>

                <h2 class="archive-title">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_brandd_black.svg" alt="BRAND D">

                </h2>

                <?php endif; ?>

        </div>

        <?php get_template_part( 'template-parts/articles', 'archivelist' ); //記事一覧 ?>

    </div>

    <?php get_template_part( 'template-parts/articles', 'submenu' ); //サブメニュー ?>

</div>

<?php get_template_part('template-parts/section-contact'); //SECTION CONTACT ?>

<?php get_footer(); ?>