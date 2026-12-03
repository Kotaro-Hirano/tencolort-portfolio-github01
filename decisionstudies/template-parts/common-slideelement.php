<?php //共通スライド ?>

<?php 

    $comingsoon = get_field('comingsoon');
    $comingsoonshow = false;
    if( $comingsoon && in_array('comingsoon', $comingsoon ) ) { //もし赤が選択されていたら
        $comingsoonshow = true;
    }

?>

<?php if (has_post_thumbnail() && !$comingsoonshow ) : //サムネイル設定有り・comingsoon設定無し?>

<a class="commonslide-element" href="<?php the_permalink() ?>">

<?php elseif (has_post_thumbnail() && $comingsoonshow) : //サムネイル設定有り・comingsoon設定有り?>

<a class="commonslide-element commonslide-element--soon">

<?php else: ?>

<a class="commonslide-element commonslide-element--imgblank <?php if($comingsoonshow) echo 'commonslide-element--soon';?>" href="<?php the_permalink() ?>">

<?php endif; ?>

    <div class="commonslide-element-contents">

        <div class="commonslide-img">

            <figure>

                <?php if (has_post_thumbnail()) : ?>

                <img src="<?php the_post_thumbnail( 'full' ); ?>" alt="">

                <?php else: ?>

                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_white.svg" alt="">

                <?php endif; ?>

            </figure>

            <div class="commonslide-img-comingsoon">

                <p>Coming<br>Soon</p>

            </div>

        </div>

        <div class="commonslide-day">

            <p><?php the_time('Y.m.d'); ?></p>

        </div>

        <div class="commonslide-category">

            <?php

                $terms = get_the_terms($post->ID,'articles_category');
                if(!empty($terms)):
                    
            ?>

            <p><?php echo($terms[0]->name); ?></p>

            <?php endif; ?>

        </div>

        <div class="commonslide-tag">

            <?php

                if ($terms = get_the_terms($post->ID, 'articles_tag')) {
                    foreach ( $terms as $term ) {
                        echo ('<p>') ;
                        echo esc_html($term->name)  ;
                        echo ('</p>') ;
                    }
                }

            ?>

        </div>

        <div class="commonslide-title">

            <?php if ( is_home() || is_front_page() ): ?>

            <p class="commonslide-title-txt contents-pc"><?php echo wp_trim_words( get_the_title(), 28 , '…' ); ?></p>
            <p class="commonslide-title-txt contents-sp"><?php echo wp_trim_words( get_the_title(), 24 , '…' ); ?></p>

            <?php elseif ( is_post_type_archive('articles') || is_singular('articles') || is_tax('articles_category') || is_tax('articles_tag') || is_tax('articles_pickup') || is_tax('articles_brand') ): ?>

            <h2 class="contents-pc"><?php echo wp_trim_words( get_the_title(), 70 , '…' ); ?></h2>
            <h2 class="contents-sp"><?php the_title(); ?></h2>

            <?php endif; ?>

        </div>

    </div>

</a>