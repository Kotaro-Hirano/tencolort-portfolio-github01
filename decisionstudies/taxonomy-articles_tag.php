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

        <div class="archive-titleline archive-titleline--txt">

            <h2 class="archive-title"><?php single_cat_title(); ?></h2>

        </div>

        <?php get_template_part( 'template-parts/articles', 'archivelist' ); //記事一覧 ?>

    </div>

    <?php get_template_part( 'template-parts/articles', 'submenu' ); //サブメニュー ?>

</div>

<?php get_template_part('template-parts/section-contact'); //SECTION CONTACT ?>

<?php get_footer(); ?>