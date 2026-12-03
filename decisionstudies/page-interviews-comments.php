<?php get_header(); ?>

    <?php

        // メインビジュアル
        get_template_part(
            'template-parts/common', 
            'lowmv', 
            array(
                'class_mv' => 'common-mv--horizontaltitle',
                'pagetitle_jp' => 'ご依頼・ご相談',
                'pagetitle_en'  => 'Service',
            )
        );

    ?>

    <?php get_template_part( 'template-parts/service', 'submenu' ); //サブメニュー ?>

    <div class="intro">

        <section class="mainread">

            <div class="mainread-txt">

                <p class="wow animate__fadeIn" data-wow-delay=".3s">『決断の正体』を起点に、<br>経営者の意思決定、顧客心理、ブランド構築、<br>デザインの役割、教育・人材育成まで、<br>幅広いテーマでの<br class="contents-sp">取材・コメント・対談に対応しています。<br>単なる知見提供ではなく、<br>「なぜ人は決めるのか」という構造的な視点から、<br>メディア読者に新しい理解を提供することを<br>目的としています。</p>

            </div>

            <div class="mainread-img">

                <figure>

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/intro.jpg" alt="">

                </figure>

            </div>

        </section>

        <section class="intro-content">

            <div class="section-title">

                <h2>主なテーマ</h2>

            </div>

            <div class="intro-content-wrap">

                <div class="intro-content-listline">

                    <div class="intro-content-listtitle">

                        <figure>

                            <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/title_theme.webp" alt="Theme">

                        </figure>
                    
                    </div>

                    <div class="intro-content-list">

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">経営者の意思決定プロセスとその裏側</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.1s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">人はなぜ「最後の一歩」で決められないのか</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.2s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">顧客心理と購買行動の構造</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.3s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">ブランドが選ばれる理由と選ばれない理由</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.4s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">デザインが感情と意思決定に与える影響</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.5s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">営業・マーケティングにおける「決断設計」</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.6s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">教育と人材育成における思考の変化</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.7s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">次世代クリエイターの育成と環境設計</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.8s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">日本 DESIGN BANK・bud brandの取り組み</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.9s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">海外建築・美術・文化視察からの学び</h3>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="intro-content-logo">

                    <figure>

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_blackcolor.svg" alt="決断学 DECISION STUDIES">

                    </figure>

                </div>

            </div>

        </section>

    </div>

    <section class="stance">

        <div class="section-title">

            <h2>取材・コメント<br>のスタンス</h2>

        </div>

        <div class="stance-read">

            <p>取材では以下のような視点でお話します。</p>

        </div>

        <div class="stance-list">

            <div class="stance-list-element">

                <p class="wow animate__fadeInUp" data-wow-delay="0.3s">事象の背景にある<br>「構造」</p>

            </div>

            <div class="stance-list-element">

                <p class="wow animate__fadeInUp" data-wow-delay="0.3s">表面的ではなく<br>「なぜそれが起きるのか」</p>

            </div>

            <div class="stance-list-element">

                <p class="wow animate__fadeInUp" data-wow-delay="0.3s">個別事例を超えた<br>「再現可能な原理」</p>

            </div>

        </div>

        <div class="stance-read">

            <p>そのため、<br>ビジネス誌・経済メディア・デザイン系メディア・<br class="contents-sp">教育系メディアなど、<br>幅広い領域に対応可能です。</p>

        </div>

    </section>

    <section class="assumption">

        <div class="section-title">

            <h2>想定<br>メディア例</h2>

        </div>

        <div class="table">

            <div class="tableline tableline--top">

                <div class="table-element table-element--01 wow animate__fadeIn" data-wow-delay="0s">

                    <figure class="paperimg">

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/paper.webp" alt="">

                    </figure>

                    <p class="papertitle">経済誌<br>・ビジネス<br>メディア</p>

                </div>

                <div class="table-element table-element--02 wow animate__fadeIn" data-wow-delay="0.1s">

                    <figure class="paperimg">

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/paper.webp" alt="">

                    </figure>

                    <p class="papertitle">デザイン<br>・建築系<br>メディア</p>

                </div>

                <div class="table-element table-element--03 wow animate__fadeIn" data-wow-delay="0.2s">

                    <figure class="paperimg">

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/paper.webp" alt="">

                    </figure>

                    <p class="papertitle">教育<br>・人材育成系<br>メディア</p>

                </div>

                <figure class="tableimg">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/table.webp" alt="">

                </figure>

                 <figure class="okumura contents-sp">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/okumura.webp" alt="奥村 友裕">

                </figure>

            </div>

            <div class="tableline tableline--bottom">

                <div class="table-element table-element--04 wow animate__fadeIn" data-wow-delay="0.3s">

                    <figure class="paperimg">

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/paper.webp" alt="">

                    </figure>

                    <p class="papertitle">Web<br>メディア<br>・オウンド<br>メディア</p>

                </div>

                <div class="table-element table-element--05 wow animate__fadeIn" data-wow-delay="0.4s">

                    <figure class="paperimg">

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/paper.webp" alt="">

                    </figure>

                    <p class="papertitle">企業広報<br>・PR記事</p>

                </div>

                <div class="table-element table-element--06 wow animate__fadeIn" data-wow-delay="0.5s">

                    <figure class="paperimg">

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/paper.webp" alt="">

                    </figure>

                    <p class="papertitle">書籍刊行<br>に伴う<br>インタビュー</p>

                </div>

                <figure class="tableimg">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/table.webp" alt="">

                </figure>

                <figure class="okumura contents-pc">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/okumura.webp" alt="">

                </figure>

            </div>

        </div>

    </section>

    <?php get_template_part( 'template-parts/service', 'profile' ); //SECTIONプロフィール ?>
    <?php get_template_part( 'template-parts/common', 'form' ); //CONTACTフォーム ?>

<?php get_footer(); ?>