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

                <p class="wow animate__fadeIn" data-wow-delay=".3s">中小企業の経営を中心に、<br>中期計画、業務改善、人材育成、<br>システムの導入まで、<br>幅広いテーマでの<br>取材・コメント・対談に対応しています。<br>専門用語をできるだけ使わず、<br>現場の具体例を交えて<br>読者に伝わりやすい説明を<br>心がけています。</p>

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

                                    <h3 class="intro-content-list-titleline__title">中期計画のつくり方と見直し方</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.1s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">利益が残る会社の数字の見方</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.2s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">業務改善を現場に定着させる方法</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.3s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">小さな会社のシステム選び</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.4s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">会議を短くする準備と進行</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.5s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">営業と製造の連携をよくする工夫</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.6s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">管理職の育成と評価制度</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.7s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">若手が定着する職場づくり</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.8s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">起業を目指す人への支援</h3>

                                </div>

                            </div>

                        </div>

                        <div class="intro-content-list-element wow animate__fadeInLeftBig" data-wow-delay="0.9s">

                            <div class="intro-content-list-arrow">

                                <div class="intro-content-list-arrow__icon"></div>

                            </div>

                            <div class="intro-content-list-details">

                                <div class="intro-content-list-titleline">

                                    <h3 class="intro-content-list-titleline__title">事業承継に向けた準備</h3>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="intro-content-logo">

                    <figure>

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/logo_blackcolor.svg" alt="サンプル経営コンサルティング">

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

            <p>取材では次の点を大切にしています。</p>

        </div>

        <div class="stance-list">

            <div class="stance-list-element">

                <p class="wow animate__fadeInUp" data-wow-delay="0.3s">数字で示せる<br>「根拠」</p>

            </div>

            <div class="stance-list-element">

                <p class="wow animate__fadeInUp" data-wow-delay="0.3s">現場で起きている<br>「具体的な出来事」</p>

            </div>

            <div class="stance-list-element">

                <p class="wow animate__fadeInUp" data-wow-delay="0.3s">読者が試せる<br>「次の行動」</p>

            </div>

        </div>

        <div class="stance-read">

            <p>経済・ビジネス系のほか、<br>業界専門誌・地域メディア・<br class="contents-sp">人事系メディアなど、<br>幅広い媒体に対応します。</p>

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

                    <p class="papertitle">製造<br>・小売の<br>業界専門誌</p>

                </div>

                <div class="table-element table-element--03 wow animate__fadeIn" data-wow-delay="0.2s">

                    <figure class="paperimg">

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/paper.webp" alt="">

                    </figure>

                    <p class="papertitle">人事<br>・人材育成系<br>メディア</p>

                </div>

                <figure class="tableimg">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/table.webp" alt="">

                </figure>

                 <figure class="speaker contents-sp">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/speaker.webp" alt="見本 太郎">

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

                    <p class="papertitle">企業広報<br>・社内報</p>

                </div>

                <div class="table-element table-element--06 wow animate__fadeIn" data-wow-delay="0.5s">

                    <figure class="paperimg">

                        <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/paper.webp" alt="">

                    </figure>

                    <p class="papertitle">地域の<br>新聞<br>・情報誌</p>

                </div>

                <figure class="tableimg">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/interviews/table.webp" alt="">

                </figure>

                <figure class="speaker contents-pc">

                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/service/speaker.png" alt="">

                </figure>

            </div>

        </div>

    </section>

    <?php get_template_part( 'template-parts/service', 'profile' ); //SECTIONプロフィール ?>
    <?php get_template_part( 'template-parts/common', 'form' ); //CONTACTフォーム ?>

<?php get_footer(); ?>