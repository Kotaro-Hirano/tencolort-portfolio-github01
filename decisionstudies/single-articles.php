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

        <div class="dayline">

            <p><?php the_time('Y.m.d'); ?></p>

        </div>

        <div class="taxonomyline">

            <?php if ($terms = get_the_terms($post->ID, 'articles_category')): ?>

            <div class="taxonomy-list taxonomy-list--category">

                    <?php foreach ( $terms as $term ):?>

                        <a class="taxonomy-element" href="<?php echo esc_url(home_url('/'.$term->taxonomy.'/'.$term->slug.'/')); ?>"><?php echo esc_html($term->name); ?></a>

                    <?php endforeach; ?>

            </div>

            <?php endif; ?>

             <?php if ($terms = get_the_terms($post->ID, 'articles_tag')): ?>

                <div class="taxonomy-list taxonomy-list--tag">

                <?php foreach ( $terms as $term ):?>

                    <a class="taxonomy-element" href="<?php echo esc_url(home_url('/'.$term->taxonomy.'/'.$term->slug.'/')); ?>"><?php echo esc_html($term->name); ?></a>

                <?php endforeach; ?>

            </div>

            <?php endif; ?>

        </div>

        <div class="pageintro">

            <div class="pagetitle">

                <h1><?php the_title(); ?></h1>

            </div>

            <?php if(get_field('mainread')): ?>

            <div class="pageread">

                <p><?php the_field('mainread') ?></p>

            </div>

            <?php endif; ?>

            <?php if(get_sub_field('question')): ?>

            <div class="question">

                <div class="question-title">

                    <h3>この記事が<br>答える問い</h3>

                </div>

                <div class="question-list">

                    <?php if( have_rows("question") ): ?>
                    <?php $i = 1; // 1. カウンターを初期化?>
                    <?php while ( have_rows("question") ) : the_row(); ?>

                        <div class="question-element">

                            <p class="question-element__index"><?php echo $i; ?></p>

                            <p class="question-element__txt"> <?php the_sub_field('question_read') ?></p>

                        </div>

                    <?php $i++; // カウンターを1増やす?>
                    <?php endwhile; ?>
                    <?php endif; ?>

                </div>

            </div>

            <?php endif; ?>

        </div>

        <div class="editor">

            <div class="editor-free">

                <?php the_content(); ?>

            </div>

        </div>

        <?php if(get_field('view')): ?>

        <div class="view">

            <div class="view-titleline">

                <h3 class="view-title">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/articles/single/logo_decisionstudies.svg" alt="DECISION STUDIES">

                </h3>

            </div>

            <div class="txtline">

                <div class="view-subtitle">

                    <p>VIEW</p>

                </div>

                <div class="view-txt">

                    <p><?php the_field('view') ?></p>

                </div>

            </div>

        </div>

        <?php endif; ?>

        <?php if(get_field('concept')): ?>

        <div class="graphline">

            <div class="graph">

                <div class="graph-bk">

                    <figure>

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/top/concepts/graph_bk.webp" alt="">

                    </figure>

                </div>

                <div class="graph-title">

                    <p class="jp">この記事で<br>扱った</p>

                    <p class="en">Concept</p>

                </div>

                <div class="gtaph-details">

                    <?php $concept = get_field('concept'); ?>

                    <?php if( $concept && in_array('deep', $concept ) ): ?>

                    <div class="gtaph-details-element gtaph-details-element--01 gtaph-details-element--active">

                    <?php else:?>

                    <div class="gtaph-details-element gtaph-details-element--01">

                    <?php endif; ?>

                        <div class="graph-element-icon">

                            <figure>

                                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/top/concepts/graph_icon01.webp" alt="">

                            </figure>
                        
                        </div>

                        <div class="graph-element-title">

                            <p>Deep Coding<br><span>（ディープコーディング）</span></p>

                        </div>

                    </div>

                    <?php if( $concept && in_array('meaning', $concept ) ): ?>

                    <div class="gtaph-details-element gtaph-details-element--02 gtaph-details-element--active">

                    <?php else:?>

                    <div class="gtaph-details-element gtaph-details-element--02">

                    <?php endif; ?>

                        <div class="graph-element-icon">

                            <figure>

                                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/top/concepts/graph_icon02.webp" alt="">

                            </figure>
                        
                        </div>

                        <div class="graph-element-title">

                            <p>意味置換</p>

                        </div>

                    </div>

                    <?php if( $concept && in_array('core', $concept ) ): ?>

                    <div class="gtaph-details-element gtaph-details-element--03 gtaph-details-element--active">

                    <?php else:?>

                    <div class="gtaph-details-element gtaph-details-element--03">

                    <?php endif; ?>

                        <div class="graph-element-icon">

                            <figure>

                                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/top/concepts/graph_icon03.webp" alt="">

                            </figure>
                        
                        </div>

                        <div class="graph-element-title">

                            <p>コア固有欲求</p>

                        </div>

                    </div>

                     <?php if( $concept && in_array('noise', $concept ) ): ?>

                    <div class="gtaph-details-element gtaph-details-element--04 gtaph-details-element--active">

                    <?php else:?>

                    <div class="gtaph-details-element gtaph-details-element--04">

                    <?php endif; ?>

                        <div class="graph-element-icon">

                            <figure>

                                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/top/concepts/graph_icon04.webp" alt="">

                            </figure>
                        
                        </div>

                        <div class="graph-element-title">

                            <p>ノイズ</p>

                        </div>

                    </div>

                    <?php if( $concept && in_array('structure', $concept ) ): ?>

                    <div class="gtaph-details-element gtaph-details-element--05 gtaph-details-element--active">

                    <?php else:?>

                    <div class="gtaph-details-element gtaph-details-element--05">

                    <?php endif; ?>

                        <div class="graph-element-icon">

                            <figure>

                                <img src="<?php echo get_template_directory_uri(); ?>/asset/img/top/concepts/graph_icon05.webp" alt="">

                            </figure>
                        
                        </div>

                        <div class="graph-element-title">

                            <p>構造仮説</p>

                        </div>

                    </div>

                </div>

            </div>

            <div class="graphshadow"></div>

        </div>

        <?php endif; ?>

        <?php

            // ページ送り用（カスタムフィールドの値によって判定）
            // 1. 現在表示している記事のIDを取得
            $current_post_id = get_the_ID();

            // 2. 除外条件（comingsoon != comingsoon）を満たす記事をすべて取得
            $args = array(

                'post_type'      => 'articles',    // カスタム投稿タイプ名
                'posts_per_page' => -1,            // 全件取得
                'post_status'    => 'publish',     // 公開済みの記事
                'meta_key' => 'comingsoon',        //カスタムフィールド名
                'meta_value' => 'comingsoon',      //カスタムフィールド値
                'meta_compare' => 'NOT LIKE',      //選択方法
                'orderby'        => 'date',        // 日付順
                'order'          => 'DESC',        // 新しい順（降順）
                'fields'         => 'ids',         // 処理を軽くするためIDのみ取得

            );

            $filtered_posts = get_posts($args);

            // 3. 取得した記事ID配列の中で、現在の記事の位置（インデックス）を調べる
            $current_index = array_search($current_post_id, $filtered_posts);

            $prev_post_id = null;
            $next_post_id = null;

            // 現在の記事が配列内に存在する場合のみ、前後のIDを特定
            if ($current_index !== false) {
                // 新しい順(DESC)の場合：インデックスがマイナス1されると「次の記事（より新しい記事）」
                if (isset($filtered_posts[$current_index - 1])) {
                    $next_post_id = $filtered_posts[$current_index - 1];
                }
                // 新しい順(DESC)の場合：インデックスがプラス1されると「前の記事（より古い記事）」
                if (isset($filtered_posts[$current_index + 1])) {
                    $prev_post_id = $filtered_posts[$current_index + 1];
                }
            }
            
        ?>
        
        <div class="pagenation">

            <div class="pagenation-tag pagenation-tag__prev">

                <?php if ($prev_post_id) : ?>

                    <a href="<?php echo get_permalink($prev_post_id); ?>">
                        
                        <p>前の記事</p>
                    
                        <div class="pagenation-arrow pagenation-arrow--prev"><div class="triangle"><span></span></div></div>
                    
                    </a>

                <?php endif; ?>

            </div>

            <div class="pagenation-tag pagenation-tag__archive">

                <a href="<?php echo esc_url(home_url('/articles/')); ?>">
                    
                    <p>一覧へ戻る</p>
                
                </a>

            </div>

            <div class="pagenation-tag pagenation-tag__next">

                <?php if ($next_post_id) : ?>

                    <a href="<?php echo get_permalink($next_post_id); ?>">
                                            
                        <div class="pagenation-arrow pagenation-arrow--next"><div class="triangle"><span></span></div></div>

                        <p>次の記事</p>
                    
                    </a>

                <?php endif; ?>

            </div>

        </div>

	</div>

	<?php get_template_part( 'template-parts/articles', 'submenu' ); //サブメニュー ?>

</div>

<?php get_template_part('template-parts/section-contact'); //SECTION CONTACT ?>

<?php get_footer(); ?>