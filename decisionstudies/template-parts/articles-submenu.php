<?php //Articlesサブメニュー ?>
<div class="submenuline">

    <div class="submenu submenu--category">

        <div class="submenu-title">

            <p class="en">New</p>

            <p class="jp">最新の記事</p>
            
        </div>

        <div class="submenu-list">

        <?php

            $args = array(
                'post_type'      => 'articles',
                'posts_per_page' => 5,
                'post_status'    => 'publish',
                'meta_key' => 'comingsoon',//カスタムフィールド名
                'meta_value' => 'comingsoon',//カスタムフィールド値
                'meta_compare' => 'NOT LIKE',//選択方法

            );
        ?>

        <?php $the_query = new WP_Query($args); ?>
    
        <?php if($the_query->have_posts()): while($the_query->have_posts()) : $the_query->the_post(); ?>

            <a class="submenu-element linkbtn" href="<?php the_permalink() ?>">

                <div class="submenu-element-title">

                    <p><?php echo wp_trim_words( get_the_title(), 12 , '…' ); ?></p>

                </div>

                <div class="arrowicon">

                    <div class="arrowicon__circle"></div>

                    <div class="arrowicon__arrow"></div>

                </div>

            </a>
    
        <?php endwhile; endif; wp_reset_postdata(); ?>

        </div>

    </div>

    <div class="submenu submenu--category">

        <div class="submenu-title">

            <p class="en">Pick Up!</p>

            <p class="jp">注目の記事</p>
            
        </div>

        <div class="submenu-list">

        <?php
        
            $args = array(
                'post_type' => array('articles'),
                'posts_per_page' => 5,
                'post_status'    => 'publish',
                'meta_key' => 'comingsoon',//カスタムフィールド名
                'meta_value' => 'comingsoon',//カスタムフィールド値
                'meta_compare' => 'NOT LIKE',//選択方法
                'tax_query' => array(
                    array(
                        'taxonomy' => 'articles_pickup',
                        'field' => 'slug',
                        'terms' => 'pickup',
                    )
                )
            );

        ?>

        <?php $the_query = new WP_Query($args); ?>
    
        <?php if($the_query->have_posts()): while($the_query->have_posts()) : $the_query->the_post(); ?>

            <a class="submenu-element linkbtn" href="<?php the_permalink() ?>">

                <div class="submenu-element-title">

                    <p><?php echo wp_trim_words( get_the_title(), 12 , '…' ); ?></p>

                </div>

                <div class="arrowicon">

                    <div class="arrowicon__circle"></div>

                    <div class="arrowicon__arrow"></div>

                </div>

            </a>

        <?php endwhile; endif; wp_reset_postdata(); ?>

        </div>

    </div>

    <div class="submenu submenu--category">

        <div class="submenu-title">

            <p class="en">Category</p>

            <p class="jp">カテゴリー</p>
            
        </div>

        <div class="submenu-list">

            <?php

                $taxonomy_slug = 'articles_category'; // ここを指定のタクソノミー名に変更

                $terms = get_terms( array(
                    'taxonomy'   => $taxonomy_slug,
                    'hide_empty' => true, // trueにすると投稿があるものだけを取得（デフォルト）
                ) );
            
            ?>
            <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>

                <?php
                    foreach ( $terms as $term ):
                    $term_link = get_term_link( $term );
                ?>

                <a class="submenu-element linkbtn" href="<?php echo(esc_url( $term_link )); ?>">

                    <div class="submenu-element-title">

                        <p><?php echo(esc_html( $term->name )); ?></p>

                    </div>

                    <div class="arrowicon">

                        <div class="arrowicon__circle"></div>

                        <div class="arrowicon__arrow"></div>

                    </div>

                </a>
                        
                <?php endforeach; ?>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>

    </div>

    <div class="submenu submenu--tag">

        <div class="submenu-title">

            <p class="en">Keyword</p>

            <p class="jp">キーワード</p>
            
        </div>

        <div class="submenu-list">

            <?php
                $taxonomy_slug = 'articles_tag'; // ここを指定のタクソノミー名に変更

                $terms = get_terms( array(
                    'taxonomy'   => $taxonomy_slug,
                    'hide_empty' => true, // trueにすると投稿があるものだけを取得（デフォルト）
                ) );
            
            ?>
            <?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>

                <?php
                    foreach ( $terms as $term ):
                    $term_link = get_term_link( $term );
                ?>

                <a class="submenu-element" href="<?php echo(esc_url( $term_link )); ?>">

                    <p><?php echo(esc_html( $term->name )); ?></p>

                </a>
                        
                <?php endforeach; ?>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>

    </div>

    <div class="submenu submenu--brand">

        <div class="submenu-list">

            <a class="submenu-element submenu-element--craftart" href="<?php echo esc_url(home_url('/articles_brand/craftart/')); ?>">

                <figure>

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_craftart_white.svg" alt="">

                </figure>

            </a>

            <a class="submenu-element submenu-element--kodate" href="<?php echo esc_url(home_url('/articles_brand/kodatebunjosoken/')); ?>">

                <figure>

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_kodate_white.svg" alt="">

                </figure>

            </a>

            <a class="submenu-element submenu-element--senoise" href="<?php echo esc_url(home_url('/articles_brand/senoise/')); ?>">

                <figure>

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_senoise_white.svg" alt="">

                </figure>

            </a>

            <a class="submenu-element submenu-element--budbrand" href="<?php echo esc_url(home_url('/articles_brand/budbrand/')); ?>">

                <figure>

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_budbrand_white.svg" alt="">

                </figure>

            </a>

        </div>

    </div>

</div>